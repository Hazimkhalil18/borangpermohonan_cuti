<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti</title>

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <!-- 1. Butang Session, Cookies dan MySQL -->
            <div class="d-flex justify-content-end gap-2 mb-3">

                <a href="index.php?sumber=session"
                   class="btn btn-sm <?= ($sumber === 'session') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Session
                </a>

                <a href="index.php?sumber=cookies"
                   class="btn btn-sm <?= ($sumber === 'cookies') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Cookies
                </a>

                <a href="index.php?sumber=mysql"
                   class="btn btn-sm <?= ($sumber === 'mysql') ? 'btn-primary' : 'btn-outline-primary' ?>">
                    MySQL
                </a>

            </div>

            <!-- 2. Kotak Borang -->
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="card-title mb-4">
                        Borang Permohonan Cuti
                    </h3>

                    <!-- Paparan sumber data -->
                    <div class="alert alert-info">
                        Sumber data dipilih:
                        <strong><?= htmlspecialchars($sumber) ?></strong>
                    </div>

                    <!-- Mesej berjaya -->
                    <?php if (!empty($mesej_berjaya)): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($mesej_berjaya) ?>
                        </div>
                    <?php endif; ?>

                    <!-- 3. Borang Permohonan -->
                    <form action="proses.php" method="POST" novalidate>

                        <!-- Nama -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Penuh <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                id="nama"
                                name="nama"
                                value="<?= htmlspecialchars($data['nama'] ?? '') ?>">

                            <?php if (isset($errors['nama'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['nama']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- No KP -->
                        <div class="mb-3">
                            <label for="no_kp" class="form-label">
                                No. Kad Pengenalan <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control <?= isset($errors['no_kp']) ? 'is-invalid' : '' ?>"
                                id="no_kp"
                                name="no_kp"
                                value="<?= htmlspecialchars($data['no_kp'] ?? '') ?>">

                            <?php if (isset($errors['no_kp'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['no_kp']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Emel -->
                        <div class="mb-3">
                            <label for="emel" class="form-label">
                                E-mel <span class="text-danger">*</span>
                            </label>

                            <input type="email"
                                class="form-control <?= isset($errors['emel']) ? 'is-invalid' : '' ?>"
                                id="emel"
                                name="emel"
                                value="<?= htmlspecialchars($data['emel'] ?? '') ?>">

                            <?php if (isset($errors['emel'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['emel']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Jenis Cuti -->
                        <div class="mb-3">
                            <label for="jenis_cuti" class="form-label">
                                Jenis Cuti <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select <?= isset($errors['jenis_cuti']) ? 'is-invalid' : '' ?>"
                                id="jenis_cuti"
                                name="jenis_cuti">

                                <option value="">-- Sila Pilih Jenis Cuti --</option>

                                <?php foreach ($senarai_cuti as $cuti): ?>
                                    <option value="<?= htmlspecialchars($cuti) ?>"
                                        <?= (($data['jenis_cuti'] ?? '') === $cuti) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cuti) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>

                            <?php if (isset($errors['jenis_cuti'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['jenis_cuti']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Tarikh -->
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="tarikh_mula" class="form-label">
                                    Tarikh Mula <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                    class="form-control <?= isset($errors['tarikh_mula']) ? 'is-invalid' : '' ?>"
                                    id="tarikh_mula"
                                    name="tarikh_mula"
                                    value="<?= htmlspecialchars($data['tarikh_mula'] ?? '') ?>">

                                <?php if (isset($errors['tarikh_mula'])): ?>
                                    <div class="invalid-feedback">
                                        <?= htmlspecialchars($errors['tarikh_mula']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tarikh_tamat" class="form-label">
                                    Tarikh Tamat <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                    class="form-control <?= isset($errors['tarikh_tamat']) ? 'is-invalid' : '' ?>"
                                    id="tarikh_tamat"
                                    name="tarikh_tamat"
                                    value="<?= htmlspecialchars($data['tarikh_tamat'] ?? '') ?>">

                                <?php if (isset($errors['tarikh_tamat'])): ?>
                                    <div class="invalid-feedback">
                                        <?= htmlspecialchars($errors['tarikh_tamat']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- Sebab Bercuti -->
                        <div class="mb-4">
                            <label for="sebab" class="form-label">
                                Sebab Bercuti <span class="text-danger">*</span>
                            </label>

                            <textarea
                                class="form-control <?= isset($errors['sebab']) ? 'is-invalid' : '' ?>"
                                id="sebab"
                                name="sebab"
                                rows="3"><?= htmlspecialchars($data['sebab'] ?? '') ?></textarea>

                            <?php if (isset($errors['sebab'])): ?>
                                <div class="invalid-feedback">
                                    <?= htmlspecialchars($errors['sebab']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- 4. Button Submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            Hantar Permohonan
                        </button>

                    </form>

                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                Sistem Permohonan Cuti Pelajar
            </p>

        </div>
    </div>
</div>

</body>
</html>
