<?php 

namespace App\Dto\Response\User\Projection;

use DateTime;

final readonly class UserProjectionResponse {
    public function __construct(
        public int $id,
        public string $surname,
        public string $email,
        public ?int $dni,
        public int $profileId,
        public string $profileName
    ) {}
}