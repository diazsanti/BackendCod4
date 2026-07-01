<?php 

namespace App\Models;

use App\Converter\User\PrimitiveToUserConverter;
use App\Converter\User\Projection\PrimitiveToUserProjectionConverter;
use App\Dto\Request\User\UserFilterRequest;
use App\Entity\User\User;
use App\Entity\User\Projection\UserProjection;
use Config\Database;
use CodeIgniter\Database\BaseConnection;
use DateTime;

final class UserModel {

    private BaseConnection $database;
    private PrimitiveToUserConverter $converter;
    private PrimitiveToUserProjectionConverter $projectionConverter;

    public function __construct() {
        $this->database = Database::connect();
        $this->converter = new PrimitiveToUserConverter();
        $this->projectionConverter = new PrimitiveToUserProjectionConverter();
    }

    public function insert(User $user): User
    {
        $query = "INSERT INTO users (username, email, password, dni, profile_id) VALUES (?, ?, ?, ?, ?) ";

        $this->database->query($query, [
            $user->getUserName(), 
            $user->getEmail(), 
            $user->getPassword(), 
            $user->getDni(),
            $user->getProfileId()
        ]);

        $id = $this->database->insertID();

        return new User(
            $id,
            $user->getUserName(), 
            $user->getEmail(), 
            $user->getPassword(), 
            $user->getDni(),
            $user->getProfileId(),
            null,
            null
        );
    }

    public function update(User $user): User
    {
        $query = "UPDATE users SET username = ?, email = ?, password = ?, dni = ?, profile_id = ?, ";
        $query.= "token = ?, token_expiration_date = ? ";
        $query.= "WHERE id = ?";

        $this->database->query($query, [
            $user->getUserName(), 
            $user->getEmail(), 
            $user->getPassword(), 
            $user->getDni(), 
            $user->getProfileId(),
            $user->getToken(),
            $user->getTokenExpirationDate()->format("Y-m-d H:i:s"),
            $user->getId()
        ]);

        return $user;
    }

    public function find(int $id): ?User
    {
        $query = "SELECT U.id, U.username, U.email, U.password, U.dni, U.profile_id, U.token, U.token_expiration_date FROM users U WHERE U.id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        $user = $this->converter->convert($primitive);

        return $user;
    }

        public function findProjection(int $id): ?UserProjection
    {
        $query = "SELECT U.id, U.username, U.email, U.dni, U.profile_id, P.name as profile_name ";
        $query.=  "FROM users U ";
        $query.= "INNER JOIN profiles P ON (U.profile_id = P.id) ";
        $query.= "WHERE U.id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        $user = $this->projectionConverter->convert($primitive);

        return $user;
    }

    public function findByEmail(string $email): ?User
    {
        $query = "SELECT U.id, U.username, U.email, U.password, U.dni, U.profile_id, U.token, U.token_expiration_date FROM users U WHERE U.email = ? ";
        $result = $this->database->query($query, [$email]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        $user = $this->converter->convert($primitive);

        return $user;        
    }

    public function findByToken(string $token): ?User
    {
        $now = new DateTime();
        $dateNow = $now->format("Y-m-d H:i:s");

        $query = "SELECT U.id, U.username, U.email, U.password, U.dni, U.profile_id, U.token, U.token_expiration_date ";
        $query.= "FROM users U ";
        $query.= "WHERE U.token = ? AND U.token_expiration_date >= ?";
        $result = $this->database->query($query, [$token, $dateNow]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        $user = $this->converter->convert($primitive);

        return $user;   

    }
     /**
     * @return User[]
     */
    public function search(UserFilterRequest $request): array 
    {
        $parameters = [];

        $selectQuery = "SELECT U.id, U.username, U.email, U.password, U.dni, U.profile_id, U.token, U.token_expiration_date ";

        $fromQuery = "FROM users U ";
        $whereQuery = "WHERE 1 = 1 ";
        if ($request->hasEmail()) {
            $whereQuery.= " AND U.email LIKE ? ";
            $email = $request->getEmail();
            $parameters[] = "%$email%";
        }

        $orderQuery = "ORDER BY U.id ASC ";

        $paginationQuery = "LIMIT ?, ? ";
        $parameters[] = $request->getPagination()->getLimit();
        $parameters[] = $request->getPagination()->getOffset();

        $fullQuery = $selectQuery.$fromQuery.$whereQuery.$orderQuery.$paginationQuery;

        $result = $this->database->query($fullQuery, $parameters);

        $primitives = $result->getResult();

        

        $entities = [];
        foreach ($primitives as $primitive) {
            $entities[] = $this->converter->convert($primitive);
        }

        return $entities;
    }

    /**
     * @return UserProjection[]
     */
    public function searchProjections(UserFilterRequest $request): array 
    {
        $parameters = [];

        $selectQuery = "SELECT U.id, U.username, U.email, U.dni, U.profile_id, P.name as profile_name ";

        $fromQuery = "FROM users U ";
        $fromQuery.= "INNER JOIN profiles P ON (U.profile_id = P.id) ";
        $whereQuery = "WHERE 1 = 1 ";
        if ($request->hasEmail()) {
            $whereQuery.= " AND U.email LIKE ? ";
            $email = $request->getEmail();
            $parameters[] = "%$email%";
        }

        $orderQuery = "ORDER BY U.id ASC ";

        $paginationQuery = "LIMIT ?, ? ";
        $parameters[] = $request->getPagination()->getLimit();
        $parameters[] = $request->getPagination()->getOffset();

        $fullQuery = $selectQuery.$fromQuery.$whereQuery.$orderQuery.$paginationQuery;

        $result = $this->database->query($fullQuery, $parameters);

        $primitives = $result->getResult();

        

        $entities = [];
        foreach ($primitives as $primitive) {
            $entities[] = $this->projectionConverter->convert($primitive);
        }

        return $entities;
    }

    public function getProfileNameById(int $profileId): string 
{
    $result = $this->database->query("SELECT name FROM profiles WHERE id = ? LIMIT 1", [$profileId]);
    $row = $result->getRow();
    return $row ? $row->name : 'user';
}



    public function delete(int $id): void
    {
        $query = "DELETE FROM users WHERE id = ?";
        $this->database->query($query, [$id]);
    }
}