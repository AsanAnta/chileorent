<?php
/**
 * ==============================================================================
 * PERTEMUAN 7: WEB PROGRAMMING - MVC ARCHITECTURE
 * TASK 02: BUILD THE CONTROLLER (Controller/ChileorentController.php)
 * ==============================================================================
 * Tema: Chileorent - Marketplace Sewa & Solusi Alih Fungsi Kostum Cosplay
 *
 * Tanggung Jawab Controller:
 * - Menangani Request dari User (Request Handling).
 * - Menjalankan method Controller: index(), show(), process().
 * - Memanggil Model (Model/Chileorent.php) untuk mengelola data.
 * - Mengirimkan data yang telah diproses ke View (View/chileorent-page.php).
 * ==============================================================================
 */

require_once __DIR__ . '/../Model/Chileorent.php';
require_once __DIR__ . '/../app/Helpers/ProgramImageHelper.php';

use App\Helpers\ProgramImageHelper;

class ChileorentController
{
    private Chileorent $model;

    /**
     * Constructor: Inisialisasi Model Chileorent & Session Flash
     */
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        $this->model = new Chileorent();
    }

    /**
     * Method index(): Menampilkan Halaman Utama Chileorent
     * Memanggil seluruh data dari Model dan mengirimkannya ke View
     */
    public function index(): void
    {
        $profile      = $this->model->getProfile();
        $programs     = $this->model->getPrograms();
        $pillars      = $this->model->getPillars();
        $programStats = $this->model->getProgramStats();
        $escrowSteps  = $this->model->getEscrowSteps();
        $faqs         = $this->model->getFaqs();

        $data = [
            'controller'      => $this,
            'model'           => $this->model,
            'name'            => $this->model->getName(),
            'period'          => $this->model->getPeriod(),
            'tagline'         => $this->model->getTagline(),
            'profile'         => $profile,
            'programs'        => $programs,
            'pillars'         => $pillars,
            'programStats'    => $programStats,
            'escrowSteps'     => $escrowSteps,
            'faqs'            => $faqs,
            'activeMethod'    => 'index',
            'feedback'        => null,
            'selectedCostume' => null,
            'filterKeyword'   => '',
            'filterStatus'    => ''
        ];

        $this->renderView(__DIR__ . '/../View/chileorent-page.php', $data);
    }

    /**
     * Method show(): Menampilkan Detail Kostum Tertentu
     * Request handling untuk parameter ID kostum
     */
    public function show(?string $id = null): void
    {
        $costumeId = $id ?? ($_GET['id'] ?? 'c1');
        $costume   = $this->model->getProgramById($costumeId);

        $profile      = $this->model->getProfile();
        $programs     = $this->model->getPrograms();
        $pillars      = $this->model->getPillars();
        $programStats = $this->model->getProgramStats();
        $escrowSteps  = $this->model->getEscrowSteps();
        $faqs         = $this->model->getFaqs();

        $data = [
            'controller'      => $this,
            'model'           => $this->model,
            'name'            => $this->model->getName(),
            'period'          => $this->model->getPeriod(),
            'tagline'         => $this->model->getTagline(),
            'profile'         => $profile,
            'programs'        => $programs,
            'pillars'         => $pillars,
            'programStats'    => $programStats,
            'escrowSteps'     => $escrowSteps,
            'faqs'            => $faqs,
            'activeMethod'    => 'show',
            'feedback'        => $costume ? "Menampilkan detail kostum: {$costume['judul']} (ID: {$costumeId})" : "Kostum ID '{$costumeId}' tidak ditemukan.",
            'selectedCostume' => $costume,
            'filterKeyword'   => '',
            'filterStatus'    => ''
        ];

        $this->renderView(__DIR__ . '/../View/chileorent-page.php', $data);
    }

    /**
     * Method process(): Memproses Request Filter / Pencarian dari User
     */
    public function process(array $request = []): void
    {
        $input   = !empty($request) ? $request : ($_POST ?: $_GET);
        $keyword = trim($input['keyword'] ?? '');
        $status  = trim($input['status'] ?? '');

        // Panggil Model dengan parameter filter
        $filteredPrograms = $this->model->getPrograms($keyword, $status);

        $profile      = $this->model->getProfile();
        $pillars      = $this->model->getPillars();
        $programStats = $this->model->getProgramStats();
        $escrowSteps  = $this->model->getEscrowSteps();
        $faqs         = $this->model->getFaqs();

        $feedback = "Method process() berhasil menyaring data: " . count($filteredPrograms) . " kostum ditemukan";
        if (!empty($keyword)) {
            $feedback .= " dengan kata kunci '{$keyword}'";
        }
        if (!empty($status) && $status !== 'all') {
            $feedback .= " status '{$status}'";
        }
        $feedback .= ".";

        $data = [
            'controller'      => $this,
            'model'           => $this->model,
            'name'            => $this->model->getName(),
            'period'          => $this->model->getPeriod(),
            'tagline'         => $this->model->getTagline(),
            'profile'         => $profile,
            'programs'        => $filteredPrograms,
            'pillars'         => $pillars,
            'programStats'    => $programStats,
            'escrowSteps'     => $escrowSteps,
            'faqs'            => $faqs,
            'activeMethod'    => 'process',
            'feedback'        => $feedback,
            'selectedCostume' => null,
            'filterKeyword'   => $keyword,
            'filterStatus'    => $status
        ];

        $this->renderView(__DIR__ . '/../View/chileorent-page.php', $data);
    }

    /**
     * ==============================================================================
     * PERTEMUAN 9, 10, 11 & 12: PROGRAM CRUD MANAGEMENT + FILE UPLOAD & STORAGE
     * ==============================================================================
     */

    /**
     * Helper internal untuk membaca & menghapus flash validation error / old input
     */
    private function pullFlashData(): array
    {
        $fieldErrors = $_SESSION['flash_field_errors'] ?? [];
        $oldInput    = $_SESSION['flash_old_input'] ?? [];
        $flashError  = $_SESSION['flash_error'] ?? null;

        unset($_SESSION['flash_field_errors'], $_SESSION['flash_old_input'], $_SESSION['flash_error']);

        return [
            'fieldErrors'  => $fieldErrors,
            'oldInput'     => $oldInput,
            'errorMessage' => $flashError ?? ($_GET['error'] ?? null),
        ];
    }

    /**
     * Helper validasi field teks (nama & deskripsi) secara seragam untuk Store & Update
     */
    private function validateProgramText(string $nama, string $deskripsi): array
    {
        $fieldErrors = [];

        if ($nama === '') {
            $fieldErrors['nama'] = 'Nama program wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $fieldErrors['nama'] = 'Nama program maksimal 100 karakter.';
        }

        if ($deskripsi === '') {
            $fieldErrors['deskripsi'] = 'Deskripsi program wajib diisi.';
        }

        return $fieldErrors;
    }

    /**
     * READ: Menampilkan daftar seluruh program dari database (Task 04: Display Image)
     */
    public function crudIndex(?string $successMessage = null): void
    {
        $programs = $this->model->getDatabasePrograms();
        $flash    = $this->pullFlashData();

        $data = [
            'controller'     => $this,
            'model'          => $this->model,
            'name'           => $this->model->getName(),
            'period'         => $this->model->getPeriod(),
            'tagline'        => $this->model->getTagline(),
            'profile'        => $this->model->getProfile(),
            'programs'       => $programs,
            'action'         => 'index',
            'editProgram'    => null,
            'successMessage' => $successMessage ?? ($_GET['msg'] ?? null),
            'errorMessage'   => $flash['errorMessage'],
            'fieldErrors'    => $flash['fieldErrors'],
            'oldInput'       => $flash['oldInput'],
        ];

        $this->renderView(__DIR__ . '/../View/programs-crud.php', $data);
    }

    /**
     * CREATE: Menampilkan form tambah program (Task 02: multipart/form-data + file image)
     */
    public function crudCreate(): void
    {
        $programs = $this->model->getDatabasePrograms();
        $flash    = $this->pullFlashData();

        $data = [
            'controller'     => $this,
            'model'          => $this->model,
            'name'           => $this->model->getName(),
            'period'         => $this->model->getPeriod(),
            'tagline'        => $this->model->getTagline(),
            'profile'        => $this->model->getProfile(),
            'programs'       => $programs,
            'action'         => 'create',
            'editProgram'    => null,
            'successMessage' => null,
            'errorMessage'   => $flash['errorMessage'],
            'fieldErrors'    => $flash['fieldErrors'],
            'oldInput'       => $flash['oldInput'],
        ];

        $this->renderView(__DIR__ . '/../View/programs-crud.php', $data);
    }

    /**
     * STORE: Menyimpan program baru & upload gambar ke storage (Task 01, 02, 03)
     */
    public function crudStore(array $request = []): void
    {
        $input = !empty($request) ? $request : $_POST;

        $nama      = trim($input['nama'] ?? '');
        $deskripsi = trim($input['deskripsi'] ?? '');

        // Validasi teks & validasi file gambar (required|image|max:2048)
        $fieldErrors = $this->validateProgramText($nama, $deskripsi);
        $uploadResult = ProgramImageHelper::validateAndStore($_FILES['image'] ?? null, true);

        if (!$uploadResult['ok']) {
            $fieldErrors['image'] = $uploadResult['error'];
        }

        if (!empty($fieldErrors)) {
            // Hapus file jika teks gagal validasi sementara gambar sempat tersimpan
            if (!empty($uploadResult['path'])) {
                ProgramImageHelper::deleteStoredImage($uploadResult['path']);
            }

            $errMsg = implode(' ', array_values($fieldErrors));
            $_SESSION['flash_field_errors'] = $fieldErrors;
            $_SESSION['flash_old_input']    = ['nama' => $nama, 'deskripsi' => $deskripsi];
            $_SESSION['flash_error']        = $errMsg;

            header('Location: index.php?action=create&error=' . urlencode($errMsg));
            exit;
        }

        $this->model->createDatabaseProgram([
            'nama'      => $nama,
            'deskripsi' => $deskripsi,
            'image'     => $uploadResult['path'],
        ]);

        header('Location: index.php?action=crud&msg=' . urlencode("Program '{$nama}' beserta gambar berhasil disimpan ke database & storage!"));
        exit;
    }

    /**
     * EDIT: Menampilkan form edit program dengan data & preview gambar lama
     */
    public function crudEdit(int|string $id): void
    {
        $programs    = $this->model->getDatabasePrograms();
        $editProgram = $this->model->getDatabaseProgramById($id);
        $flash       = $this->pullFlashData();

        if (!$editProgram) {
            header('Location: index.php?action=crud&error=' . urlencode("Program ID #{$id} tidak ditemukan."));
            exit;
        }

        $data = [
            'controller'     => $this,
            'model'          => $this->model,
            'name'           => $this->model->getName(),
            'period'         => $this->model->getPeriod(),
            'tagline'        => $this->model->getTagline(),
            'profile'        => $this->model->getProfile(),
            'programs'       => $programs,
            'action'         => 'edit',
            'editProgram'    => $editProgram,
            'successMessage' => null,
            'errorMessage'   => $flash['errorMessage'],
            'fieldErrors'    => $flash['fieldErrors'],
            'oldInput'       => $flash['oldInput'],
        ];

        $this->renderView(__DIR__ . '/../View/programs-crud.php', $data);
    }

    /**
     * UPDATE: Menyimpan perubahan program & mengganti gambar jika ada file baru (Task 02 & 03)
     */
    public function crudUpdate(int|string $id, array $request = []): void
    {
        $existing = $this->model->getDatabaseProgramById($id);
        if (!$existing) {
            header('Location: index.php?action=crud&error=' . urlencode("Program ID #{$id} tidak ditemukan."));
            exit;
        }

        $input     = !empty($request) ? $request : $_POST;
        $nama      = trim($input['nama'] ?? '');
        $deskripsi = trim($input['deskripsi'] ?? '');

        $fieldErrors  = $this->validateProgramText($nama, $deskripsi);
        $uploadResult = ProgramImageHelper::validateAndStore($_FILES['image'] ?? null, false);

        if (!$uploadResult['ok']) {
            $fieldErrors['image'] = $uploadResult['error'];
        }

        if (!empty($fieldErrors)) {
            if (!empty($uploadResult['path'])) {
                ProgramImageHelper::deleteStoredImage($uploadResult['path']);
            }

            $errMsg = implode(' ', array_values($fieldErrors));
            $_SESSION['flash_field_errors'] = $fieldErrors;
            $_SESSION['flash_old_input']    = ['nama' => $nama, 'deskripsi' => $deskripsi];
            $_SESSION['flash_error']        = $errMsg;

            header('Location: index.php?action=edit&id=' . urlencode((string) $id) . '&error=' . urlencode($errMsg));
            exit;
        }

        $finalImagePath = $existing['image'] ?? null;
        if (!empty($uploadResult['path'])) {
            // Hapus gambar lama jika diganti dengan gambar baru
            ProgramImageHelper::deleteStoredImage($finalImagePath);
            $finalImagePath = $uploadResult['path'];
        }

        $updated = $this->model->updateDatabaseProgram($id, [
            'nama'      => $nama,
            'deskripsi' => $deskripsi,
            'image'     => $finalImagePath,
        ]);

        if ($updated) {
            header('Location: index.php?action=crud&msg=' . urlencode("Program ID #{$id} berhasil diperbarui di database!"));
            exit;
        }

        header('Location: index.php?action=crud&error=' . urlencode("Gagal memperbarui program ID #{$id}."));
        exit;
    }

    /**
     * DESTROY: Menghapus program dari database sekaligus menghapus file gambar di storage
     */
    public function crudDestroy(int|string $id): void
    {
        $existing = $this->model->getDatabaseProgramById($id);
        $deleted  = $this->model->deleteDatabaseProgram($id);

        if ($deleted) {
            ProgramImageHelper::deleteStoredImage($existing['image'] ?? null);
            header('Location: index.php?action=crud&msg=' . urlencode("Program ID #{$id} berhasil dihapus dari database & storage!"));
            exit;
        }

        header('Location: index.php?action=crud&error=' . urlencode("Gagal menghapus program ID #{$id}."));
        exit;
    }

    /**
     * Helper Method: Mengirim data ke View
     */
    private function renderView(string $viewPath, array $data = []): void
    {
        extract($data);

        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo "<h1>Error: View tidak ditemukan di {$viewPath}</h1>";
        }
    }
}
