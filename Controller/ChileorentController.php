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

class ChileorentController
{
    private Chileorent $model;

    /**
     * Constructor: Inisialisasi Model Chileorent
     */
    public function __construct()
    {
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
     * PERTEMUAN 9: PROGRAM CRUD MANAGEMENT (TASK 03)
     * ==============================================================================
     */

    /**
     * READ: Menampilkan daftar seluruh program dari database
     */
    public function crudIndex(?string $successMessage = null): void
    {
        $programs = $this->model->getDatabasePrograms();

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
            'errorMessage'   => $_GET['error'] ?? null
        ];

        $this->renderView(__DIR__ . '/../View/programs-crud.php', $data);
    }

    /**
     * CREATE: Menampilkan form tambah program
     */
    public function crudCreate(): void
    {
        $programs = $this->model->getDatabasePrograms();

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
            'errorMessage'   => $_GET['error'] ?? null
        ];

        $this->renderView(__DIR__ . '/../View/programs-crud.php', $data);
    }

    /**
     * STORE: Menyimpan program baru ke database (Task 02: Validasi required|max:100)
     */
    public function crudStore(array $request = []): void
    {
        $input = !empty($request) ? $request : $_POST;

        $nama      = trim($input['nama'] ?? '');
        $deskripsi = trim($input['deskripsi'] ?? '');

        // TASK 02: Validasi input data
        $errors = [];
        if ($nama === '') {
            $errors[] = "Nama wajib diisi.";
        } elseif (mb_strlen($nama) > 100) {
            $errors[] = "Nama maksimal 100 karakter.";
        }

        if ($deskripsi === '') {
            $errors[] = "Deskripsi wajib diisi.";
        }

        if (!empty($errors)) {
            $errMsg = implode(" ", $errors);
            header("Location: index.php?action=create&error=" . urlencode($errMsg));
            exit;
        }

        $this->model->createDatabaseProgram([
            'nama'      => $nama,
            'deskripsi' => $deskripsi
        ]);

        header("Location: index.php?action=crud&msg=" . urlencode("Program '{$nama}' berhasil disimpan ke database!"));
        exit;
    }

    /**
     * EDIT: Menampilkan form edit program dengan data lama terisi
     */
    public function crudEdit(int|string $id): void
    {
        $programs    = $this->model->getDatabasePrograms();
        $editProgram = $this->model->getDatabaseProgramById($id);

        if (!$editProgram) {
            header("Location: index.php?action=crud&error=" . urlencode("Program ID #{$id} tidak ditemukan."));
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
            'errorMessage'   => $_GET['error'] ?? null
        ];

        $this->renderView(__DIR__ . '/../View/programs-crud.php', $data);
    }

    /**
     * UPDATE: Menyimpan perubahan data program ke database (Task 02: Validasi required|max:100)
     */
    public function crudUpdate(int|string $id, array $request = []): void
    {
        $input = !empty($request) ? $request : $_POST;

        $nama      = trim($input['nama'] ?? '');
        $deskripsi = trim($input['deskripsi'] ?? '');

        // TASK 02: Validasi input data
        $errors = [];
        if ($nama === '') {
            $errors[] = "Nama wajib diisi.";
        } elseif (mb_strlen($nama) > 100) {
            $errors[] = "Nama maksimal 100 karakter.";
        }

        if ($deskripsi === '') {
            $errors[] = "Deskripsi wajib diisi.";
        }

        if (!empty($errors)) {
            $errMsg = implode(" ", $errors);
            header("Location: index.php?action=edit&id=" . urlencode($id) . "&error=" . urlencode($errMsg));
            exit;
        }

        $updated = $this->model->updateDatabaseProgram($id, [
            'nama'      => $nama,
            'deskripsi' => $deskripsi
        ]);

        if ($updated) {
            header("Location: index.php?action=crud&msg=" . urlencode("Program ID #{$id} berhasil diperbarui di database!"));
            exit;
        }

        header("Location: index.php?action=crud&error=" . urlencode("Gagal memperbarui program ID #{$id}."));
        exit;
    }

    /**
     * DESTROY: Menghapus program dari database
     */
    public function crudDestroy(int|string $id): void
    {
        $deleted = $this->model->deleteDatabaseProgram($id);

        if ($deleted) {
            header("Location: index.php?action=crud&msg=" . urlencode("Program ID #{$id} berhasil dihapus dari database!"));
            exit;
        }

        header("Location: index.php?action=crud&msg=" . urlencode("Gagal menghapus program ID #{$id}."));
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
