<?php


namespace App\Infraestructure\Repositories;

use App\Domain\Repositories\UserRepositoryInterface;
use App\Domain\Entities\User;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Name;
use Illuminate\Support\Facades\Hash;
use App\Models\User as EloquentUserModel;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?User
    {
        $userModel = EloquentUserModel::find($id);

        return $userModel ? $this->toDomain($userModel) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $user = EloquentUserModel::where('email', $email)->first();
        return $user ? $this->toDomain($user) : null;
    }

    public function save(User $user): void
    {


        $eloquent = EloquentUserModel::create(
            [
                'name' => $user->name()->value(),
                'email' => $user->email()->value(),
                'password' => Hash::make($user->password()->value()),
            ]
        );
        $user->setId($eloquent->id);
    }

    public function update(User $user): void
    {
        $eloquent = EloquentUserModel::find($user->id());
        if ($eloquent) {
            $eloquent->name = $user->name()->value();
            $eloquent->email = $user->email()->value();
            $eloquent->save();
        }
    }

    public function delete(int $id): void
    {
        EloquentUserModel::destroy($id);
    }

    public function all(): array
    {
        $users = EloquentUserModel::all();
        return $users->map(fn($user) => $this->toDomain($user))->toArray();
    }


    private function toDomain(EloquentUserModel $model): User
    {
        return User::create(
            id: $model->id,
            name: new Name($model->name),
            email: new Email($model->email),
            password: null,           // ou deixar um Password vazio opcional
            hashedPassword: $model->password,
        );
    }
}
