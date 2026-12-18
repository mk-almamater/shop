<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Testni podatki: zaženete z "php artisan migrate:fresh --seed".
     * Datumi so relativni na današnji dan, da so statusi vedno smiselni.
     */
    public function run(): void
    {
        // --- Podjetja ---

        $kos = Customer::create([
            'company' => 'Arhitektura Kos d.o.o.',
            'tax_number' => 'SI48213957',
            'first_name' => 'Maja',
            'last_name' => 'Kos',
            'phone' => '041 582 310',
            'email' => 'maja.kos@arhitektura-kos.si',
            'note' => 'Stalna stranka. Račun na podjetje, plačilo v 15 dneh.',
        ]);

        $geoterra = Customer::create([
            'company' => 'GeoTerra, geodetske storitve d.o.o.',
            'tax_number' => 'SI73920148',
            'first_name' => 'Tomaž',
            'last_name' => 'Zupan',
            'phone' => '031 447 902',
            'email' => 'tomaz.zupan@geoterra.si',
        ]);

        $bilanca = Customer::create([
            'company' => 'Računovodstvo Bilanca d.o.o.',
            'tax_number' => 'SI26871430',
            'first_name' => 'Petra',
            'last_name' => 'Horvat',
            'phone' => '040 218 655',
            'email' => 'petra@bilanca-racunovodstvo.si',
            'note' => 'Strežnik prinesejo sami. Pred posegom obvezno pokličite Petro.',
        ]);

        // --- Fizične osebe ---

        $luka = Customer::create([
            'first_name' => 'Luka',
            'last_name' => 'Novak',
            'phone' => '051 309 774',
            'email' => 'luka.novak@gmail.com',
            'note' => 'Študent strojništva, uporablja SolidWorks.',
        ]);

        $ana = Customer::create([
            'first_name' => 'Ana',
            'last_name' => 'Kranjc',
            'phone' => '041 760 128',
        ]);

        // --- Računalniki ---

        // v delu
        $c = $kos->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P16 Gen 2',
            'serial_number' => 'PF4KD7R2',
            'accessories' => 'polnilec 230 W, torba',
            'problem' => "Pregreva se in ugaša pri renderiranju (Revit, Enscape).\nProsim čiščenje in pregled hlajenja.",
            'estimated_price' => 45,
            'received_at' => now()->subDays(3)->setTime(9, 15),
        ]);
        $c->extraRepairs()->create(['description' => 'Zamenjava termalne paste in termalnih blazinic na GPU', 'price' => 25]);

        // prevzet
        $kos->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P1 Gen 7',
            'serial_number' => 'PF5A93LM',
            'accessories' => 'polnilec USB-C 140 W',
            'problem' => 'Nadgradnja RAM na 64 GB in SSD na 2 TB, prenos obstoječega sistema.',
            'work_done' => 'Vgrajen 2× 32 GB LPDDR5x CAMM2 in 2 TB NVMe SSD, sistem kloniran, preverjeno delovanje.',
            'estimated_price' => 420,
            'received_at' => now()->subDays(16)->setTime(10, 30),
            'completed_at' => now()->subDays(13)->setTime(15, 0),
            'picked_up_at' => now()->subDays(12)->setTime(8, 45),
        ]);

        // v delu + dodatno popravilo (stranka želi nov Windows)
        $c = $geoterra->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P14s Gen 5',
            'serial_number' => 'PF4YB1Q8',
            'accessories' => 'polnilec 65 W',
            'problem' => 'Razlit čaj po tipkovnici, tipke E, R in T ne delujejo.',
            'estimated_price' => 110,
            'received_at' => now()->subDays(2)->setTime(13, 20),
        ]);
        $c->extraRepairs()->create(['description' => 'Namestitev Windows 11 Pro (stranka želi svež sistem)', 'price' => 60]);

        // dokončan, čaka na prevzem
        $geoterra->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P16v Gen 2',
            'serial_number' => 'PF4R82ZN',
            'accessories' => 'brez',
            'problem' => 'Ne polni se, LED pri priključku utripa oranžno.',
            'work_done' => 'Okvarjen DC/USB-C priključek, zamenjan. Baterija preverjena (92 % kapacitete).',
            'estimated_price' => 90,
            'received_at' => now()->subDays(9)->setTime(11, 0),
            'completed_at' => now()->subDays(6)->setTime(16, 10),
        ]);

        // strežnik v delu
        $c = $bilanca->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkSystem SR650 V3',
            'serial_number' => 'J30AK7F2',
            'accessories' => '2× napajalni kabel, ključ sprednje maske',
            'problem' => "XClarity javlja okvaro diska 3 v RAID 5 polju.\nZamenjava diska in ponovna izgradnja polja. Podatki se NE smejo izgubiti.",
            'estimated_price' => 350,
            'received_at' => now()->subDay()->setTime(7, 50),
        ]);
        $c->extraRepairs()->create(['description' => 'Posodobitev firmware (XClarity Controller, UEFI)', 'price' => 80]);

        // strežnik prevzet
        $bilanca->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkSystem ST250 V3',
            'serial_number' => 'J30BQ4M9',
            'accessories' => 'napajalni kabel',
            'problem' => 'Letni servis: čiščenje, pregled diskov in varnostnih kopij.',
            'work_done' => 'Očiščen, diski brez napak (SMART OK), preverjena obnova iz varnostne kopije.',
            'estimated_price' => 150,
            'received_at' => now()->subDays(40)->setTime(9, 0),
            'completed_at' => now()->subDays(38)->setTime(14, 30),
            'picked_up_at' => now()->subDays(37)->setTime(10, 0),
        ]);

        // dokončan, čaka na prevzem + dodatno popravilo
        $c = $luka->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P16s Gen 3',
            'serial_number' => 'PF5C20TX',
            'accessories' => 'polnilec 65 W, miška',
            'problem' => 'Razbit zaslon (padec z mize).',
            'work_done' => 'Zamenjan zaslon 16" WUXGA in levi tečaj zaslona.',
            'estimated_price' => 260,
            'received_at' => now()->subDays(7)->setTime(12, 40),
            'completed_at' => now()->subDay()->setTime(17, 5),
        ]);
        $c->extraRepairs()->create(['description' => 'Zamenjava zlomljenega tečaja zaslona', 'price' => 45]);

        // pravkar prejet
        $ana->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P1 Gen 7',
            'serial_number' => 'PF5D11HW',
            'accessories' => 'polnilec USB-C 140 W',
            'problem' => "Zelo počasen, ventilator ves čas na polno, sum na virus.\nFotografije na disku D ohraniti!",
            'estimated_price' => 50,
            'received_at' => now()->setTime(8, 30),
        ]);

        // star nalog, prevzet
        $ana->computers()->create([
            'brand' => 'Lenovo',
            'model' => 'ThinkPad P15 Gen 2',
            'serial_number' => 'PF3HW8KA',
            'accessories' => 'polnilec 170 W',
            'problem' => 'Baterija zdrži samo še 20 minut.',
            'work_done' => 'Zamenjana baterija (originalna Lenovo, 94 Wh).',
            'estimated_price' => 135,
            'received_at' => now()->subDays(65)->setTime(15, 0),
            'completed_at' => now()->subDays(61)->setTime(11, 0),
            'picked_up_at' => now()->subDays(60)->setTime(16, 20),
        ]);
    }
}
