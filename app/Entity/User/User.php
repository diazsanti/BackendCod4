<?php 

namespace App\Entity\User;

use App\Dto\Request\User\UserRequest;
use DateTime;

final class User {
    public function __construct(
        private ?int $id,
        private string $username,
        private string $email,
        private string $password,
        private ?int $dni,
        private int $profileId,
        private ?string $token,
        private ?DateTime $tokenExpirationDate
    ) {}

    public function update(UserRequest $request): void
    {
        $this->username = $request->getUserName();
        $this->email = $request->getEmail();
        $this->dni = $request->getDni();
        $this->profileId = $request->getProfileId();

        if ($request->getPassword() !== null && trim($request->getPassword()) !== '') {
            $this->password = password_hash($request->getPassword(), PASSWORD_BCRYPT);
        }
    }

    public function getId(): ?int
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

    public function getPassword(): string
    {
        return $this->password;
    }
        
    public function getDni(): ?int
    {
        return $this->dni;
    }

    public function getProfileId(): int
    {
        return $this->profileId;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getTokenExpirationDate(): ?DateTime
    {
        return $this->tokenExpirationDate;
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    public function generateToken(): void
    {
        $this->token = md5($this->email.rand(1000,9999).date("YmdHis"));
        $this->tokenExpirationDate = new DateTime("+1 hours");
    }

    public static function convertFromRequest(UserRequest $request): User
    {
        return new User(
            null,
            $request->getUserName(),
            $request->getEmail(),
            password_hash($request->getPassword(), PASSWORD_BCRYPT),
            $request->getDni(),
            $request->getProfileId(),
            null,
            null
        );
    }
} 