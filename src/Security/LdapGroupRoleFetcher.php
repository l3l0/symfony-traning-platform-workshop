<?php

declare(strict_types=1);

namespace App\Security;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Ldap\LdapInterface;
use Symfony\Component\Ldap\Security\RoleFetcherInterface;

final class LdapGroupRoleFetcher implements RoleFetcherInterface
{
    private const GROUP_TO_ROLE = [
        'ROLE_USER' => 'ROLE_USER',
        'ROLE_TRAINER' => 'ROLE_TRAINER',
    ];

    public function __construct(
        private readonly Ldap $ldap,
        #[Autowire('%env(resolve:LDAP_ADMIN_DN)%')]
        private readonly string $adminDn,
        #[Autowire('%env(resolve:LDAP_ADMIN_PASSWORD)%')]
        private readonly string $adminPassword,
        #[Autowire('%env(resolve:LDAP_GROUPS_DN)%')]
        private readonly string $groupsDn,
    ) {
    }

    /**
     * @return list<string>
     */
    public function fetchRoles(Entry $entry): array
    {
        $this->ldap->bind($this->adminDn, $this->adminPassword);

        $memberDn = $this->ldap->escape($entry->getDn(), '', LdapInterface::ESCAPE_FILTER);
        $groups = $this->ldap
            ->query($this->groupsDn, sprintf('(&(objectClass=groupOfNames)(member=%s))', $memberDn))
            ->execute();

        $roles = [];
        foreach ($groups as $group) {
            foreach ($group->getAttribute('cn') ?? [] as $groupName) {
                if (is_string($groupName) && isset(self::GROUP_TO_ROLE[$groupName])) {
                    $roles[] = self::GROUP_TO_ROLE[$groupName];
                }
            }
        }

        sort($roles);

        return array_values(array_unique($roles));
    }
}
