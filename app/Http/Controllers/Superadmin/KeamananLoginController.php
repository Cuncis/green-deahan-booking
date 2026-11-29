<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\KeamananLoginService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\SuspiciousLogin\Models\LoginAttempt;

/**
 * Halaman Keamanan Login: riwayat login semua pengguna platform (superadmin
 * dan staf tenant) dengan skor risiko dari spatie/laravel-suspicious-login.
 * Hanya superadmin (grup rute superadmin). Hanya membaca, tidak ada aksi.
 */
class KeamananLoginController extends Controller
{
    /** @var array<int, int> */
    private const PER_HALAMAN = [25, 50, 100];

    public function __construct(private readonly KeamananLoginService $keamananLogin) {}

    public function index(Request $request): Response
    {
        $kata = mb_substr(trim((string) $request->query('q')), 0, 100);
        $jenis = (string) $request->query('jenis', KeamananLoginService::JENIS_SEMUA);
        $jenis = array_key_exists($jenis, KeamananLoginService::PILIHAN_JENIS) ? $jenis : KeamananLoginService::JENIS_SEMUA;
        $perHalaman = (int) $request->query('per_halaman', self::PER_HALAMAN[0]);
        $perHalaman = in_array($perHalaman, self::PER_HALAMAN, true) ? $perHalaman : self::PER_HALAMAN[0];

        $daftar = $this->keamananLogin->query($kata, $jenis)
            ->with('authenticatable')
            ->paginate($perHalaman)
            ->withQueryString();

        // Nama bisnis untuk tenant di halaman ini saja, satu query.
        $namaTenant = Tenant::query()
            ->whereIn('id', $daftar->getCollection()->map(fn (LoginAttempt $attempt) => $attempt->getProperty('tenant_id'))->filter()->unique())
            ->pluck('nama_bisnis', 'id');

        $daftar->setCollection($daftar->getCollection()->map(fn (LoginAttempt $attempt) => $this->keamananLogin->formatEntri($attempt, $namaTenant)));

        return Inertia::render('superadmin/KeamananLogin', [
            'daftar' => $daftar,
            'filter' => ['q' => $kata, 'jenis' => $jenis, 'perHalaman' => $perHalaman],
            'pilihanJenis' => collect(KeamananLoginService::PILIHAN_JENIS)->map(fn (string $label, string $nilai) => ['nilai' => $nilai, 'label' => $label])->values(),
            'pilihanPerHalaman' => self::PER_HALAMAN,
            'ringkasan' => $this->keamananLogin->ringkasan(),
            'lokasiAktif' => config('suspicious-login.geolocation.driver') === 'maxmind',
        ]);
    }
}
