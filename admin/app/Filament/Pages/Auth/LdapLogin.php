<?php declare(strict_types=1);

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

/**
 * Ldap login page class
 *
 * @package  App
 * @category Filament
 * @author   Nguyen Van Nguyen - nguyennv@iwayvietnam.com
 */
class LdapLogin extends BaseLogin
{
    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'mail' => $data['email'],
            'password' => $data['password'],
            'fallback' => [
                'email' => $request->email,
                'password' => $request->password,
            ],
        ];
    }
}
