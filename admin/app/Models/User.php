<?php declare(strict_types=1);

namespace App\Models;

use App\Enums\Avatar;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use LdapRecord\Laravel\Auth\LdapAuthenticatable;
use LdapRecord\Laravel\Auth\AuthenticatesWithLdap;

/**
 * User model class
 *
 * @package  App
 * @category Models
 * @author   Nguyen Van Nguyen - nguyennv@iwayvietnam.com
 */
class User extends Authenticatable implements FilamentUser, HasAvatar, LdapAuthenticatable
{
    use HasApiTokens, HasFactory, Notifiable, AuthenticatesWithLdap;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ["name", "email", "password"];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = ["password", "remember_token"];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            "email_verified_at" => "datetime",
            "password" => "hashed",
        ];
    }

    /**
     * User can access admin panel.
     *
     * @return bool
     */
    public function canAccessPanel(Panel $panel): bool
    {
        $domain = config("emd.app_domain");
        if (!empty($domain)) {
            return str_ends_with($this->email, "@" . $domain);
        }
        return false;
    }

    protected static function boot(): void
    {
        parent::boot();

        static::deleting(static function (self $model) {
            $model->clients()->delete();
            $model->tokens()->delete();
        });
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $avatar = Avatar::User;
        return asset("avatars/{$avatar->value}");
    }

    public function getLdapDomainColumn(): string
    {
        return 'domain';
    }

    public function getLdapGuidColumn(): string
    {
        return 'guid';
    }
}
