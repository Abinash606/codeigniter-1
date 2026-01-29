<?= view('layouts/header', ['title' => 'Dashboard']) ?>
<?= view('layouts/sidebar') ?>

<div class="main-content">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0">Overview</h2>
            <p class="text-muted">
                Welcome back, <?= esc(session('user_name') ?? 'Administrator') ?>.
            </p>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-4 mb-5">

        <!-- USERS -->
        <div class="col-md-3">
            <div class="glass-panel p-4 d-flex align-items-center bg-white">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fa-solid fa-users text-primary fa-xl"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0"><?= esc($totalUsers) ?></h4>
                    <small class="text-muted">Active Users</small>
                </div>
            </div>
        </div>

        <!-- RESPONSES -->
        <div class="col-md-3">
            <div class="glass-panel p-4 d-flex align-items-center bg-white">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fa-solid fa-file-signature text-success fa-xl"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0"><?= esc($todayResponses) ?></h4>
                    <small class="text-muted">Responses Today</small>
                </div>
            </div>
        </div>

        <!-- COMPANIES -->
        <div class="col-md-3">
            <div class="glass-panel p-4 d-flex align-items-center bg-white">
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fa-solid fa-briefcase text-warning fa-xl"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0"><?= esc($activeClients) ?></h4>
                    <small class="text-muted">Active Clients</small>
                </div>
            </div>
        </div>

    </div>

    <!-- SURVEY TABLE -->
    <div class="glass-panel bg-white p-4">

        <h5 class="fw-bold mb-4">Recent Surveys</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Survey</th>
                        <th>Company</th>
                        <th>Responses</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (!empty($surveys)): ?>
                        <?php foreach ($surveys as $survey): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($survey['title']) ?></strong><br>
                                    <small class="text-muted"><?= esc($survey['code']) ?></small>
                                </td>
                                <td><?= esc($survey['company']) ?></td>
                                <td><?= esc($survey['responses']) ?>/<?= esc($survey['target']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $survey['status'] === 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($survey['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                No surveys found
                            </td>
                        </tr>
                    <?php endif ?>

                </tbody>
            </table>
        </div>

    </div>

</div>

<?= view('layouts/footer') ?>