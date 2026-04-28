<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="min-h-screen flex items-center justify-center relative overflow-hidden" style="background:#0a0a0a;">
  <!-- BG -->
  <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80');"></div>
  <div class="absolute inset-0" style="background:radial-gradient(ellipse at center,rgba(249,115,22,.08) 0%,transparent 70%);"></div>

  <!-- Card -->
  <div class="relative w-full max-w-md mx-4">
    <!-- Top accent bar -->
    <div class="h-1 w-full" style="background:linear-gradient(90deg,#f97316,#dc2626);"></div>

    <div class="bg-gray-950 border border-white/10 p-10" style="background:#111;">
      <!-- Logo -->
      <div class="text-center mb-10">
        <div class="font-heading text-4xl font-black tracking-widest mb-2">
          <span class="text-gradient">POWER</span><span class="text-white">GYM</span>
        </div>
        <div class="text-xs text-gym-orange font-bold uppercase tracking-[4px] mb-1">Admin Portal</div>
        <div class="text-gray-500 text-sm">Sign in to access the management panel</div>
      </div>

      <form action="<?php echo URLROOT; ?>/users/login" method="POST">
        <!-- Email -->
        <div class="mb-5">
          <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">
            <i class="fas fa-envelope text-gym-orange mr-1"></i> Email Address
          </label>
          <input type="email" name="email" value="<?php echo $data['email']; ?>"
            placeholder="admin@powergym.com"
            class="w-full px-4 py-3 bg-white/5 border text-white text-sm outline-none transition focus:border-gym-orange placeholder-gray-600
            <?php echo (!empty($data['email_err'])) ? 'border-red-500' : 'border-white/15'; ?>"
            style="border-radius:0;">
          <?php if(!empty($data['email_err'])): ?>
          <div class="text-red-400 text-xs mt-1 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> <?php echo $data['email_err']; ?></div>
          <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="mb-8">
          <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">
            <i class="fas fa-lock text-gym-orange mr-1"></i> Password
          </label>
          <input type="password" name="password" value="<?php echo $data['password']; ?>"
            placeholder="••••••••"
            class="w-full px-4 py-3 bg-white/5 border text-white text-sm outline-none transition focus:border-gym-orange placeholder-gray-600
            <?php echo (!empty($data['password_err'])) ? 'border-red-500' : 'border-white/15'; ?>"
            style="border-radius:0;">
          <?php if(!empty($data['password_err'])): ?>
          <div class="text-red-400 text-xs mt-1 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> <?php echo $data['password_err']; ?></div>
          <?php endif; ?>
        </div>

        <!-- Submit -->
        <button type="submit"
          class="w-full py-4 text-white font-black uppercase tracking-widest text-sm transition-all btn-glow"
          style="background:linear-gradient(135deg,#f97316,#ea580c);border-radius:0;border:none;cursor:pointer;">
          <i class="fas fa-sign-in-alt mr-2"></i> Sign In to Dashboard
        </button>
      </form>

      <div class="text-center mt-6">
        <a href="<?php echo URLROOT; ?>" class="text-gray-600 hover:text-gym-orange transition text-xs uppercase tracking-widest font-bold">
          <i class="fas fa-arrow-left mr-1"></i> Back to Website
        </a>
      </div>
    </div>
    <!-- Bottom info -->
    <div class="text-center mt-4 text-gray-700 text-xs uppercase tracking-widest">PowerGym &copy; <?php echo date('Y'); ?></div>
  </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>
