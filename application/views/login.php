<?php $this->load->view('header/header'); ?>

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/devflink-login.css">

<body class="devflink-auth">
	<?php
  $exception = $this->session->userdata('exception');
  if (isset($exception)) {
    echo $exception;
    $this->session->unset_userdata('exception');
    }
  ?>

  <main class="devflink-auth__wrap">
    <div class="devflink-auth__bg" aria-hidden="true"></div>

    <section class="devflink-auth__card" aria-label="DevFlink ERP Sign in">
      <div class="devflink-auth__brand devflink-auth__brand--focus">
        <div class="devflink-auth__logo">
          <?php
            $loginLogo = (!empty($company) && !empty($company->com_logo))
              ? base_url('upload/company/'.$company->com_logo)
              : base_url('assets/assets/images/DevFlink-Logo-V2.png');
            $loginLogoAlt = (!empty($company) && !empty($company->com_name))
              ? $company->com_name
              : 'DevFlink ERP';
          ?>
          <img
            src="<?php echo $loginLogo; ?>"
            alt="<?php echo $loginLogoAlt; ?>"
            loading="lazy"
          >
        </div>
        <div class="devflink-auth__brandtext">
          <div class="devflink-auth__product"><?php echo !empty($company->com_name) ? $company->com_name : 'DevFlink ERP'; ?></div>
          <div class="devflink-auth__subtitle">Sign in to continue</div>
        </div>
      </div>

      <form class="devflink-auth__form" action="<?php echo base_url('Login/login_process'); ?>" method="post" autocomplete="on">
        <div class="devflink-field">
          <label class="devflink-label" for="username">Email / Mobile</label>
          <div class="devflink-input">
            <span class="devflink-input__icon" aria-hidden="true">
              <i class="fa-solid fa-envelope"></i>
            </span>
            <input
              id="username"
              name="username"
              type="text"
              placeholder="admin or 0189xxxxxxx"
              required
              autofocus
            />
		</div>
        </div>

        <div class="devflink-field">
          <label class="devflink-label" for="password">Password</label>
          <div class="devflink-input">
            <span class="devflink-input__icon" aria-hidden="true">
              <i class="fa-solid fa-key"></i>
            </span>
            <input
              id="password"
              name="password"
              type="password"
              placeholder="Enter your password"
              required
            />
            <button type="button" class="devflink-input__action" id="togglePassword" aria-label="Show password">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="devflink-auth__row">
          <label class="devflink-check">
            <input type="checkbox" id="remember" name="remember" value="1">
            <span>Remember me</span>
        </label>
          <a class="devflink-link" href="<?php echo base_url('forgetPassword'); ?>">Forgot password?</a>
        </div>

        <button class="devflink-btn" type="submit">
          Sign In
          <span class="devflink-btn__arrow" aria-hidden="true">→</span>
        </button>

        <div class="devflink-auth__footer">
          <span>© <?php echo date('Y'); ?> DevFlink</span>
          <span class="devflink-auth__dot">•</span>
          <a href="https://www.devflink.com" target="_blank" rel="noopener noreferrer">DevFlink</a>
        </div>
      </form>
    </section>
  </main>

	<script>
    (function () {
      var btn = document.getElementById('togglePassword');
      var input = document.getElementById('password');
      if (!btn || !input) return;

      btn.addEventListener('click', function () {
        var isPassword = input.getAttribute('type') === 'password';
        input.setAttribute('type', isPassword ? 'text' : 'password');
        btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        btn.innerHTML = isPassword
          ? '<i class="fa-regular fa-eye-slash"></i>'
          : '<i class="fa-regular fa-eye"></i>';
		});
    })();
	</script>
</body>

</html>
