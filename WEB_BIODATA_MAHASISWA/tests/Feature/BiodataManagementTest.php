<?php

namespace Tests\Feature;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BiodataManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_biodata_routes(): void
    {
        $response = $this->get(route('biodata.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_the_biodata_list(): void
    {
        $user = User::factory()->create();
        $biodata = Biodata::factory()->for($user)->create([
            'nama_lengkap' => 'Aulia Rahma Putri',
        ]);

        $response = $this->actingAs($user)->get(route('biodata.index'));

        $response->assertOk();
        $response->assertSee('Aulia Rahma Putri');
        $response->assertSee($biodata->nim);
    }

    public function test_user_without_biodata_can_view_the_create_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('biodata.create'));

        $response->assertOk();
        $response->assertSee('Tambah Biodata Mahasiswa');
    }

    public function test_user_with_biodata_cannot_open_another_create_form(): void
    {
        $user = User::factory()->create();
        Biodata::factory()->for($user)->create();

        $response = $this->actingAs($user)->get(route('biodata.create'));

        $response->assertForbidden();
    }

    public function test_owner_can_view_the_detail_and_edit_pages(): void
    {
        $user = User::factory()->create();
        $biodata = Biodata::factory()->for($user)->create([
            'nama_lengkap' => 'Nadia Putri',
        ]);

        $this->actingAs($user)
            ->get(route('biodata.show', $biodata))
            ->assertOk()
            ->assertSee('Nadia Putri')
            ->assertSee('Detail Biodata');

        $this->actingAs($user)
            ->get(route('biodata.edit', $biodata))
            ->assertOk()
            ->assertSee('Edit Biodata Mahasiswa')
            ->assertSee($biodata->nim);
    }

    public function test_user_can_store_biodata_with_a_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('biodata.store'), $this->validPayload([
            'foto' => UploadedFile::fake()->image('profil.jpg')->size(500),
        ]));

        $biodata = Biodata::query()->firstOrFail();

        $response->assertRedirect(route('biodata.show', $biodata));
        $response->assertSessionHas('success', 'Biodata berhasil ditambahkan.');
        $this->assertDatabaseHas('biodatas', [
            'user_id' => $user->id,
            'nim' => '2210102001',
            'nama_lengkap' => 'Nadia Putri',
        ]);
        $this->assertNotNull($biodata->foto);
        Storage::disk('public')->assertExists($biodata->foto);
    }

    public function test_biodata_requires_all_mandatory_fields(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('biodata.store'), []);

        $response->assertSessionHasErrors([
            'nim',
            'nama_lengkap',
            'program_studi',
            'jenis_kelamin',
            'tanggal_lahir',
            'no_hp',
            'alamat',
        ]);
        $this->assertDatabaseCount('biodatas', 0);
    }

    public function test_biodata_validation_rejects_invalid_phone_duplicate_nim_and_invalid_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $existingBiodata = Biodata::factory()->create(['nim' => '2210102002']);

        $response = $this->actingAs($user)->post(route('biodata.store'), $this->validPayload([
            'nim' => $existingBiodata->nim,
            'no_hp' => '0812abc',
            'foto' => UploadedFile::fake()->image('dokumen.gif'),
        ]));

        $response->assertSessionHasErrors([
            'nim' => 'NIM sudah terdaftar. Gunakan NIM lain.',
            'no_hp' => 'Nomor HP harus berupa angka dengan panjang 10 sampai 15 digit.',
            'foto' => 'Foto profil harus berformat jpg, jpeg, atau png.',
        ]);
        $this->assertDatabaseCount('biodatas', 1);
    }

    public function test_owner_can_update_biodata_and_replace_the_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $biodata = Biodata::factory()->for($user)->create([
            'foto' => 'foto-biodata/foto-lama.jpg',
        ]);
        Storage::disk('public')->put('foto-biodata/foto-lama.jpg', 'lama');

        $response = $this->actingAs($user)->put(route('biodata.update', $biodata), $this->validPayload([
            'nim' => $biodata->nim,
            'nama_lengkap' => 'Nama Diperbarui',
            'foto' => UploadedFile::fake()->image('foto-baru.png')->size(600),
        ]));

        $response->assertRedirect(route('biodata.show', $biodata));
        $response->assertSessionHas('success', 'Biodata berhasil diperbarui.');
        $this->assertDatabaseHas('biodatas', [
            'id' => $biodata->id,
            'nama_lengkap' => 'Nama Diperbarui',
        ]);
        Storage::disk('public')->assertMissing('foto-biodata/foto-lama.jpg');
        Storage::disk('public')->assertExists($biodata->fresh()->foto);
    }

    public function test_other_user_cannot_update_or_delete_someone_elses_biodata(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $biodata = Biodata::factory()->for($owner)->create();

        $this->actingAs($otherUser)
            ->put(route('biodata.update', $biodata), $this->validPayload(['nim' => $biodata->nim]))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('biodata.destroy', $biodata))
            ->assertForbidden();

        $this->assertModelExists($biodata);
    }

    public function test_owner_can_delete_biodata_and_its_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $biodata = Biodata::factory()->for($user)->create([
            'foto' => 'foto-biodata/foto-hapus.jpg',
        ]);
        Storage::disk('public')->put('foto-biodata/foto-hapus.jpg', 'foto');

        $response = $this->actingAs($user)->delete(route('biodata.destroy', $biodata));

        $response->assertRedirect(route('biodata.index'));
        $response->assertSessionHas('success', 'Biodata berhasil dihapus.');
        $this->assertModelMissing($biodata);
        Storage::disk('public')->assertMissing('foto-biodata/foto-hapus.jpg');
    }

    /**
     * Build a valid biodata payload.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nim' => '2210102001',
            'nama_lengkap' => 'Nadia Putri',
            'program_studi' => 'TI',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2004-05-17',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Pendidikan No. 10, Bandung',
        ], $overrides);
    }
}
