<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Region;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class VehicleBookingSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
        // Create test region  
        $this->region = Region::create([
            'nama' => 'Jakarta Pusat',
            'jenis' => 'kantor_pusat',
            'alamat' => 'Jl. Test No. 123'
        ]);
        
        // Create test vehicle
        $this->vehicle = Vehicle::create([
            'nama' => 'Toyota Avanza Test',
            'plat_nomor' => 'B 1234 TEST',
            'jenis' => 'angkutan_orang',
            'asal' => 'milik_sendiri',
            'status' => 'tersedia',
            'region_id' => $this->region->id,
            'konsumsi_bbm' => 12.5
        ]);
        
        // Create test driver
        $this->driver = Driver::create([
            'nama' => 'John Doe',
            'telepon' => '081234567890',
            'no_sim' => '1234567890123456',
            'status' => 'aktif'
        ]);
        
        $this->actingAs($this->user);
    }

    public function test_can_create_booking()
    {
        $bookingData = [
            'user_id' => $this->user->id,
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'tgl_mulai' => Carbon::now()->addDays(1),
            'tgl_selesai' => Carbon::now()->addDays(2),
            'tujuan' => 'Bandung',
            'keperluan' => 'Perjalanan dinas',
            'status' => 'pending'
        ];

        $booking = Booking::create($bookingData);

        $this->assertDatabaseHas('bookings', [
            'tujuan' => 'Bandung',
            'keperluan' => 'Perjalanan dinas',
            'status' => 'pending'
        ]);
    }

    public function test_can_create_vehicle()
    {
        $vehicle = Vehicle::create([
            'nama' => 'Honda Civic',
            'plat_nomor' => 'B 5678 TEST',
            'jenis' => 'angkutan_orang',
            'asal' => 'sewa',
            'status' => 'tersedia',
            'region_id' => $this->region->id
        ]);

        $this->assertDatabaseHas('vehicles', [
            'nama' => 'Honda Civic',
            'plat_nomor' => 'B 5678 TEST',
            'jenis' => 'angkutan_orang',
            'asal' => 'sewa'
        ]);
    }

    public function test_can_create_driver()
    {
        $driver = Driver::create([
            'nama' => 'Jane Smith',
            'telepon' => '082345678901',
            'no_sim' => '9876543210123456',
            'status' => 'aktif'
        ]);

        $this->assertDatabaseHas('drivers', [
            'nama' => 'Jane Smith',
            'telepon' => '082345678901',
            'status' => 'aktif'
        ]);
    }

    public function test_can_create_region()
    {
        $region = Region::create([
            'nama' => 'Surabaya',
            'jenis' => 'kantor_cabang',
            'alamat' => 'Jl. Surabaya No. 456'
        ]);

        $this->assertDatabaseHas('regions', [
            'nama' => 'Surabaya',
            'jenis' => 'kantor_cabang'
        ]);
    }

    public function test_booking_relationships()
    {
        $booking = Booking::create([
            'user_id' => $this->user->id,
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'tgl_mulai' => Carbon::now()->addDays(1),
            'tgl_selesai' => Carbon::now()->addDays(2),
            'tujuan' => 'Test Destination',
            'keperluan' => 'Test Purpose',
            'status' => 'pending'
        ]);

        // Test relationships
        $this->assertInstanceOf(User::class, $booking->user);
        $this->assertInstanceOf(Vehicle::class, $booking->vehicle);
        $this->assertInstanceOf(Driver::class, $booking->driver);
        
        $this->assertEquals($this->user->id, $booking->user->id);
        $this->assertEquals($this->vehicle->id, $booking->vehicle->id);
        $this->assertEquals($this->driver->id, $booking->driver->id);
    }

    public function test_vehicle_belongs_to_region()
    {
        $this->assertInstanceOf(Region::class, $this->vehicle->region);
        $this->assertEquals($this->region->id, $this->vehicle->region->id);
    }

    public function test_can_filter_vehicles_by_status()
    {
        Vehicle::create([
            'nama' => 'Available Vehicle',
            'plat_nomor' => 'B 1111 AVL',
            'jenis' => 'angkutan_orang',
            'asal' => 'milik_sendiri',
            'status' => 'tersedia',
            'region_id' => $this->region->id
        ]);

        Vehicle::create([
            'nama' => 'Maintenance Vehicle',
            'plat_nomor' => 'B 2222 MNT',
            'jenis' => 'angkutan_barang',
            'asal' => 'sewa',
            'status' => 'maintenance',
            'region_id' => $this->region->id
        ]);

        $availableVehicles = Vehicle::where('status', 'tersedia')->get();
        $maintenanceVehicles = Vehicle::where('status', 'maintenance')->get();

        $this->assertGreaterThanOrEqual(1, $availableVehicles->count());
        $this->assertEquals(1, $maintenanceVehicles->count());
    }

    public function test_can_filter_drivers_by_status()
    {
        Driver::create([
            'nama' => 'Active Driver',
            'telepon' => '081111111111',
            'no_sim' => '1111111111111111',
            'status' => 'aktif'
        ]);

        Driver::create([
            'nama' => 'Inactive Driver',
            'telepon' => '082222222222',
            'no_sim' => '2222222222222222',
            'status' => 'tidak_aktif'
        ]);

        $activeDrivers = Driver::where('status', 'aktif')->get();
        $inactiveDrivers = Driver::where('status', 'tidak_aktif')->get();

        $this->assertGreaterThanOrEqual(1, $activeDrivers->count());
        $this->assertEquals(1, $inactiveDrivers->count());
    }

    public function test_vehicle_status_changes()
    {
        $this->assertEquals('tersedia', $this->vehicle->status);
        
        $this->vehicle->update(['status' => 'digunakan']);
        $this->assertEquals('digunakan', $this->vehicle->fresh()->status);
        
        $this->vehicle->update(['status' => 'maintenance']);
        $this->assertEquals('maintenance', $this->vehicle->fresh()->status);
    }

    public function test_driver_status_changes()
    {
        $this->assertEquals('aktif', $this->driver->status);
        
        $this->driver->update(['status' => 'tidak_aktif']);
        $this->assertEquals('tidak_aktif', $this->driver->fresh()->status);
    }

    public function test_booking_date_validation()
    {
        $startDate = Carbon::now()->addDays(1);
        $endDate = Carbon::now()->addDays(2);

        $booking = Booking::create([
            'user_id' => $this->user->id,
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'tgl_mulai' => $startDate,
            'tgl_selesai' => $endDate,
            'tujuan' => 'Test Destination',
            'keperluan' => 'Test Purpose',
            'status' => 'pending'
        ]);

        $this->assertTrue($booking->tgl_selesai->gt($booking->tgl_mulai));
    }
}