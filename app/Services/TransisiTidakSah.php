<?php

namespace App\Services;

use DomainException;

/** Dilempar ketika perubahan status tidak sesuai alur yang sah. */
class TransisiTidakSah extends DomainException
{
}
