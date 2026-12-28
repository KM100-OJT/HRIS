<?php

namespace Tests\Feature;

use App\Enums\CivilStatus;
use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Models\Employee;
use App\Models\Entity;
use App\Services\EmployeeIdCardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeMediaPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_photo_and_signature_persist_in_database_and_rehydrate_when_disk_is_wiped(): void
    {
        Storage::fake('public');

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        Storage::disk('public')->put('employee-photos/test-avatar.png', $pngBytes);
        Storage::disk('public')->put('employee-signatures/test-sig.png', $pngBytes);

        $entity = Entity::factory()->create();

        $employee = Employee::create([
            'entity_id' => $entity->id,
            'employee_number' => 'MEDIA-001',
            'first_name' => 'Media',
            'last_name' => 'Test',
            'birthdate' => '1995-01-01',
            'sex' => Gender::Male,
            'civil_status' => CivilStatus::Single,
            'email' => 'media.test@example.com',
            'employment_status' => EmploymentStatus::Regular,
            'date_hired' => '2024-01-01',
            'basic_salary' => 25000,
            'photo_path' => 'employee-photos/test-avatar.png',
            'signature_path' => 'employee-signatures/test-sig.png',
        ]);

        $this->assertNotNull($employee->photo_data);
        $this->assertNotNull($employee->signature_data);
        $this->assertStringStartsWith('data:image/png;base64,', $employee->photo_data);

        // Simulate ephemeral container restart wiping public disk
        Storage::disk('public')->delete([
            'employee-photos/test-avatar.png',
            'employee-signatures/test-sig.png',
        ]);
        $this->assertFalse(Storage::disk('public')->exists('employee-photos/test-avatar.png'));

        $service = app(EmployeeIdCardService::class);
        $photoUrl = $service->photoUrl($employee->fresh());
        $signatureUrl = $service->signatureUrl($employee->fresh());

        $this->assertNotNull($photoUrl);
        $this->assertStringContainsString('employee-photos/test-avatar.png', $photoUrl);
        $this->assertStringContainsString('employee-signatures/test-sig.png', (string) $signatureUrl);
        $this->assertTrue(Storage::disk('public')->exists('employee-photos/test-avatar.png'));
        $this->assertTrue(Storage::disk('public')->exists('employee-signatures/test-sig.png'));
    }
}
