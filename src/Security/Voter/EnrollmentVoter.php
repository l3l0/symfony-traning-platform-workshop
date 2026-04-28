<?php

declare(strict_types=1);

namespace App\Security\Voter;

use App\Entity\Enrollment;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends Voter<string, Enrollment>
 */
final class EnrollmentVoter extends Voter
{
    public const VIEW = 'ENROLLMENT_VIEW';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::VIEW === $attribute && $subject instanceof Enrollment;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof UserInterface) {
            $vote?->addReason('Enrollment summary requires an authenticated user.');

            return false;
        }

        if (in_array('ROLE_TRAINER', $token->getRoleNames(), true)) {
            return true;
        }

        if ($user->getUserIdentifier() === $subject->getParticipantEmail()) {
            return true;
        }

        $vote?->addReason('Participant can only open their own enrollment summary.');

        return false;
    }

    public function supportsAttribute(string $attribute): bool
    {
        return self::VIEW === $attribute;
    }

    public function supportsType(string $subjectType): bool
    {
        return is_a($subjectType, Enrollment::class, true);
    }
}
