<?php

namespace App\Libraries;

/**
 * Menyimpan user yang terautentikasi pada request saat ini.
 * Diisi oleh AuthFilter, dibaca oleh controller.
 */
class AuthContext
{
    public static ?object $user = null;

    /** ID baris api_tokens yang dipakai request ini — untuk logout/revoke */
    public static ?int $tokenId = null;
}
