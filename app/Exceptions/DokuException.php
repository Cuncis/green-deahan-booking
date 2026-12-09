<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Gagal bicara dengan API DOKU. Pesannya aman ditampilkan atau dicatat:
 * tidak pernah berisi Secret Key, Client ID, atau header request.
 */
class DokuException extends RuntimeException {}
