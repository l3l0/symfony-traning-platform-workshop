<?php

declare(strict_types=1);

namespace App\Command;

use App\Security\LdapGroupRoleFetcher;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Ldap;

#[AsCommand(
    name: 'app:ldap:check',
    description: 'Smoke-checks the OpenLDAP connection configured for the workshop.',
)]
final class LdapCheckCommand extends Command
{
    public function __construct(
        private readonly Ldap $ldap,
        #[Autowire('%env(resolve:LDAP_ADMIN_DN)%')]
        private readonly string $adminDn,
        #[Autowire('%env(resolve:LDAP_ADMIN_PASSWORD)%')]
        private readonly string $adminPassword,
        #[Autowire('%env(resolve:LDAP_USERS_DN)%')]
        private readonly string $usersDn,
        #[Autowire('%env(resolve:LDAP_USER_DN_PATTERN)%')]
        private readonly string $userDnPattern,
        private readonly LdapGroupRoleFetcher $roleFetcher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('user', InputArgument::OPTIONAL, 'LDAP uid used for the bind smoke test.', 'participant@example.com')
            ->addOption('password', null, InputOption::VALUE_REQUIRED, 'Password used for the user bind smoke test.', 'symfony-demo');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $user = $input->getArgument('user');
        $password = $input->getOption('password');

        if (!is_string($user) || '' === $user) {
            $output->writeln('<error>The user argument must be a non-empty string.</error>');

            return Command::FAILURE;
        }

        if (!is_string($password) || '' === $password) {
            $output->writeln('<error>The password option must be a non-empty string.</error>');

            return Command::FAILURE;
        }

        $this->ldap->bind($this->adminDn, $this->adminPassword);
        $entries = $this->ldap->query($this->usersDn, '(uid=*)')->execute();
        $uids = [];
        $rolesByUser = [];

        foreach ($entries as $entry) {
            foreach ($entry->getAttribute('uid') ?? [] as $uid) {
                if (is_string($uid)) {
                    $uids[] = $uid;
                    $rolesByUser[$uid] = $this->roleFetcher->fetchRoles($entry);
                }
            }
        }

        sort($uids);
        $output->writeln(sprintf('<info>LDAP users:</info> %s', implode(', ', $uids)));
        foreach ($uids as $uid) {
            $output->writeln(sprintf('<info>LDAP roles for %s:</info> %s', $uid, implode(', ', $rolesByUser[$uid] ?? [])));
        }

        $userDn = str_replace('{user_identifier}', $user, $this->userDnPattern);
        $this->ldap->bind($userDn, $password);
        $output->writeln(sprintf('<info>User bind OK:</info> %s', $userDn));

        return Command::SUCCESS;
    }
}
