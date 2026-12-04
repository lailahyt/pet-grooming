<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_tampil_dengan_data_awal(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Mandi Biasa')
            ->assertSee('Booking Sekarang');
    }

    public function test_form_booking_tampil(): void
    {
        $this->seed();

        $this->get('/booking')
            ->assertOk()
            ->assertSee('Kirim Booking');
    }
}
