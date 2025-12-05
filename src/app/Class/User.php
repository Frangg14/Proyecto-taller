<?php

namespace App\Class;

use App\Enum\UserType;
use App\Model\UserModel;
use Ramsey\Uuid\Nonstandard\Uuid;
use Ramsey\Uuid\UuidInterface;
use Respect\Validation\Exceptions\NestedValidationException;
use Respect\Validation\Validator as v;

class User
{
    private UuidInterface $id;
    private string $nombre;
    private string $email;
    private string $passwd;
    private string $direccion;
    private string $telefono;
    private UserType $type = UserType::NORMAL;
    public function __construct(UuidInterface $id, string $email, string $nombre, string $passwd)
    {
        $this->email = $email;
        $this->id = $id;
        $this->nombre = $nombre;
        $this->passwd = $passwd;
        $this->direccion = "Sin direccion";
        $this->telefono = "000000000";
    }

    public function getDireccion(): string
    {
        return $this->direccion;
    }

    public function setDireccion(string $direccion): User
    {
        $this->direccion = $direccion;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): User
    {
        $this->email = $email;
        return $this;
    }

    public function getId(): UuidInterface
    {
        return $this->id;
    }

    public function setId(UuidInterface $id): User
    {
        $this->id = $id;
        return $this;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): User
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): User
    {
        $this->telefono = $telefono;
        return $this;
    }

    public function getPasswd(): string
    {
        return $this->passwd;
    }
    public function setPasswd(string $passwd): User
    {
        $this->passwd = $passwd;
        return $this;
    }

    public function getType(): UserType
    {
        return $this->type;
    }

    public function setType(UserType $type): User
    {
        $this->type = $type;
        return $this;
    }
    public static function createFromArray(array $userData): User
    {
        if(!key_exists("id", $userData)){
            $userData["id"] = Uuid::uuid4()->toString();
            $userData["passwd"] = password_hash($userData["passwd"], PASSWORD_DEFAULT);
        }

        $usuario = new User(
            Uuid::fromString($userData["id"]),
            $userData['email'],
            $userData['nombre'],
            $userData['passwd']
        );
        $usuario->setDireccion($userData['direccion']);
        $usuario->setTelefono($userData['telefono']);
        $usuario->setType(UserType::createFromString($userData['type']));
        return $usuario;
    }


    public static function validateUserCreation(array $userData): array|true {
        try {
            v::key('nombre',v::stringType()->length(3,32))
                ->key('email', v::email())
                ->key('passwd', v::stringType()->length(8,32))
                ->key('direccion', v::stringType()->length(8,32))
                ->key('telefono', v::number()->length(9,9))
                ->key('type', v::in(['admin', 'normal']))
                ->assert($userData);
        } catch (NestedValidationException $e){
            return $e->getMessages();
        }
        //El usuario ha superado el proceso de evaluación
        return true;
    }

    public static function editFromArray(User $usuario, array $userData): User
    {
        $usuario->setNombre($userData['nombre']??$usuario->getNombre());
        $usuario->setEmail($userData['email'])??$usuario->getEmail();
        if(isset($userData['passwd'])){
            $usuario->setPasswd(password_hash($userData['passwd'], PASSWORD_DEFAULT));
        }
        $usuario->setDireccion($userData['direccion']??$usuario->getDireccion());
        $usuario->setTelefono($userData['telefono']??$usuario->getTelefono());
        $usuario->setType(UserType::createFromString($userData['type']??$usuario->getType()));

        return $usuario;
    }
    public static function validateUserUpdate(array $userData): array|true{
        try {
            v::key('nombre',v::stringType()->length(3,32),false)
                ->key('email', v::email(), false)
                ->key('passwd', v::stringType()->length(8,32), false)
                ->key('direccion', v::stringType(8,40), false)
                ->key('telefono', v::stringType()->length(9,9), false)
                ->key('type', v::in(['admin', 'normal']), false)
                ->assert($userData);
        } catch (NestedValidationException $e){
            return $e->getMessages();
        }
        return true;
    }

    function isAdmin(): bool{
        if($this->getType() === UserType::ADMIN){
            return true;
        } else {
            return false;
        }
    }
}