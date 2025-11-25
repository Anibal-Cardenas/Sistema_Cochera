<?php require_once ROOT_PATH . 'views/header.php'; ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Editar Usuario</h1>
    <div class="card mb-4">
        <div class="card-body">
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <form action="index.php?controller=User&action=update" method="POST">
                <input type="hidden" name="username" value="<?= htmlspecialchars($this->user->username) ?>">
                <div class="mb-3">
                    <label for="username" class="form-label">Nombre de Usuario</label>
                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($this->user->username) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($this->user->email) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Nueva Contraseña (dejar en blanco para no cambiar)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Rol</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= $this->user->role == 'user' ? 'selected' : '' ?>>Usuario</option>
                        <option value="Administrador" <?= $this->user->role == 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                    </select>
                </div>
                <div class="text-end">
                    <a href="index.php?controller=User&action=index" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'views/footer.php'; ?>
