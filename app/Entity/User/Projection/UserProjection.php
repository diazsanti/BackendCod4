<?php 

namespace App\Entity\User\Projection;


final class UserProjection {
    public function __construct(
        private int $id,
        private string $username,
        private string $email, 
        private ?int $dni,
        private int $profileId,
        private string $profileName

    ) {}



    public function getId(): int
    {
        return $this->id;
    }

    public function getUserName(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

        
    public function getDni(): ?int
    {
        return $this->dni;
    }

    public function getProfileId(): int
    {
        return $this->profileId;
    }

    public function getProfileName(): string
    {
        return $this->profileName;
    }


} 