<?php

namespace Tests\Unit;

use App\Support\Telephone;
use PHPUnit\Framework\TestCase;

/**
 * Format commun des téléphones : 9 chiffres, sans espaces ni indicatif (E3-02).
 */
class TelephoneTest extends TestCase
{
    public function test_les_espaces_points_et_tirets_sont_retires(): void
    {
        $this->assertSame('771234567', Telephone::normaliser('77 123 45 67'));
        $this->assertSame('771234567', Telephone::normaliser('77-123.45.67'));
    }

    public function test_l_indicatif_du_senegal_est_retire(): void
    {
        $this->assertSame('771234567', Telephone::normaliser('+221 77 123 45 67'));
        $this->assertSame('771234567', Telephone::normaliser('00221771234567'));
    }

    public function test_un_numero_deja_au_bon_format_ne_change_pas(): void
    {
        $this->assertSame('771234567', Telephone::normaliser('771234567'));
    }
}
