<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <form action="/auth/register" method="POST" class="mx-auto w-100" style="max-width: 400px;">

        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input name="name" type="text" class="form-control" id="name" value="<?= $_SESSION['old']['name'] ?? '' ?>">

            <?php
            if (isset($_SESSION['errors']['name'])) {
            ?>
                <span style="color: red;"><?= htmlspecialchars($_SESSION['errors']['name']) ?></span>
            <?php
            };
            ?>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input name="email" type="email" class="form-control" id="email" value="<?= $_SESSION['old']['email'] ?? '' ?>">
        </div>

        <?php
        if (isset($_SESSION['errors']['email'])) {
        ?>
            <span style="color: red;"><?= htmlspecialchars($_SESSION['errors']['email']) ?></span>
        <?php
        };
        ?>

        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input name="password" type="password" class="form-control" id="password">
        </div>

        <div class="mb-3">
            <label for="password_confirm" class="form-label">Подтверждение пароля</label>
            <input name="password_confirm" type="password" class="form-control" id="password_confirm">
        </div>

        <div class="d-grid">
            <button type="submit" class="theme-primary btn-solid btn-styled mt-4">Зарегистрироваться</button>
        </div>
    </form>
</div>