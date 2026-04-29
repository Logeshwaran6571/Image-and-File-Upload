<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="auth-layout" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <section class="panel auth-panel" style="max-width: 500px; width: 100%;">
        <div class="auth-copy" style="text-align: center; margin-bottom: 2rem;">
            <span class="page-kicker" style="color: var(--brand); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Secure Access</span>
            <h1 style="margin-top: 0.5rem; color: var(--text);">Sign in to Workspace</h1>
        </div>

        <form id="signin" action="<?= base_url('login') ?>" method="post">
            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="name@test.com" style="border-radius: 12px; padding: 12px;">
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••" style="border-radius: 12px; padding: 12px;">
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="padding: 1rem; font-weight: 700; border-radius: 12px; font-size: 1rem;">Sign In to Dashboard</button>
        </form>

        <div id="demo-accounts" class="demo-accounts" style="margin-top: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
            <p style="font-size: 0.8rem; color: var(--muted); text-align: center; margin-bottom: 1rem;">Demo Access Credentials:</p>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div style="background: rgba(0, 70, 255, 0.05); padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.85rem; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600;">Student:</span>
                    <code style="color: var(--brand-strong);">student@test.com / password</code>
                </div>
                <div style="background: rgba(0, 70, 255, 0.05); padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.85rem; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600;">Faculty:</span>
                    <code style="color: var(--brand-strong);">faculty@test.com / password</code>
                </div>
            </div>
        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    <?php if (isset($error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Login Error',
            text: '<?= esc($error) ?>',
            confirmButtonColor: 'var(--brand)'
        });
    <?php endif; ?>

    <?php if (isset($validation)): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Validation Failed',
            html: '<?= str_replace(["\r", "\n"], '', $validation->listErrors()) ?>',
            confirmButtonColor: 'var(--brand)'
        });
    <?php endif; ?>
</script>
<?= $this->endSection() ?>
