<?php

namespace App\Service\EmailOperator;

use App\Entity\User;
use App\Enum\GenderEnum;

class UserEmailProvider implements EmailVariableProviderInterface
{
    public function __construct(private readonly User $user)
    {
    }

    /**
     * @return array<string, string>
     */
    public function getReplacements(): array
    {
        $gender = $this->user->getGender();

        return [
            '[firstName]' => $this->user->getFirstName(),
            '[lastName]' => $this->user->getLastName(),
            '[email]' => $this->user->getEmail(),
            '[gender]' => $gender instanceof GenderEnum ? $gender->value : '',
        ];
    }

    public function getEmail(): string
    {
        return $this->user->getEmail();
    }
}
