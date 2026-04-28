<?php require APPROOT . '/views/inc/header.php'; ?>

<!-- NAVBAR -->
<nav id="main-nav" class="nav-glass fixed w-full z-50 top-0">
  <div class="container mx-auto px-6 h-16 flex items-center justify-between">
    <a href="<?php echo URLROOT; ?>" class="font-heading text-3xl font-black tracking-widest">
      <span class="text-gradient">POWER</span><span class="text-white">GYM</span>
    </a>
    <div class="hidden md:flex items-center space-x-8">
      <a href="#home"     class="nav-link text-gray-300 hover:text-white text-sm font-semibold uppercase tracking-wider">Home</a>
      <a href="#about"    class="nav-link text-gray-300 hover:text-white text-sm font-semibold uppercase tracking-wider">About</a>
      <a href="#plans"    class="nav-link text-gray-300 hover:text-white text-sm font-semibold uppercase tracking-wider">Plans</a>
      <a href="#trainers" class="nav-link text-gray-300 hover:text-white text-sm font-semibold uppercase tracking-wider">Trainers</a>
      <a href="#gallery"  class="nav-link text-gray-300 hover:text-white text-sm font-semibold uppercase tracking-wider">Facilities</a>
    </div>
    <div class="flex items-center gap-4">
      <a href="<?php echo URLROOT; ?>/users/login" class="btn-glow hidden md:inline-flex items-center gap-2 bg-gym-orange text-white px-6 py-2.5 text-sm font-bold uppercase tracking-widest">
        <i class="fas fa-lock text-xs"></i> Admin Login
      </a>
      <button id="menu-btn" class="md:hidden text-white text-xl p-2"><i class="fas fa-bars"></i></button>
    </div>
  </div>
  <div id="mobile-menu" class="hidden md:hidden bg-black/95 border-t border-gym-orange/20">
    <div class="container mx-auto px-6 py-4 flex flex-col space-y-2">
      <a href="#home"     class="py-2 text-gray-300 hover:text-gym-orange font-semibold uppercase text-sm tracking-widest">Home</a>
      <a href="#about"    class="py-2 text-gray-300 hover:text-gym-orange font-semibold uppercase text-sm tracking-widest">About</a>
      <a href="#plans"    class="py-2 text-gray-300 hover:text-gym-orange font-semibold uppercase text-sm tracking-widest">Plans</a>
      <a href="#trainers" class="py-2 text-gray-300 hover:text-gym-orange font-semibold uppercase text-sm tracking-widest">Trainers</a>
      <a href="#gallery"  class="py-2 text-gray-300 hover:text-gym-orange font-semibold uppercase text-sm tracking-widest">Facilities</a>
      <a href="<?php echo URLROOT; ?>/users/login" class="mt-2 py-3 bg-gym-orange text-white font-bold text-center text-sm uppercase tracking-widest">Admin Login</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
  <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80');"></div>
  <div class="absolute inset-0" style="background:linear-gradient(135deg,rgba(0,0,0,.88) 0%,rgba(20,5,0,.75) 50%,rgba(0,0,0,.92) 100%);"></div>
  <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[700px] h-[300px]" style="background:radial-gradient(ellipse,rgba(249,115,22,.18) 0%,transparent 70%);"></div>
  <div class="relative container mx-auto px-6 text-center pt-16">
    <div class="inline-flex items-center gap-2 border border-gym-orange/40 bg-gym-orange/10 text-gym-orange px-4 py-1.5 text-xs font-bold uppercase tracking-[3px] mb-8">
      <span class="w-1.5 h-1.5 bg-gym-orange rounded-full animate-pulse"></span> Now Accepting New Members
    </div>
    <h1 class="font-heading font-black text-white mb-6" style="font-size:clamp(3.5rem,10vw,8rem);line-height:.9;letter-spacing:-1px;">
      PUSH YOUR<br><span class="text-gradient">LIMITS</span>
    </h1>
    <p class="text-gray-300 text-lg md:text-xl mb-10 max-w-2xl mx-auto font-light leading-relaxed">
      The ultimate fitness destination. Professional trainers, state-of-the-art equipment, and a community built for results.
    </p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
      <a href="#plans" class="btn-glow w-full sm:w-auto bg-gym-orange text-white px-10 py-4 font-bold uppercase tracking-widest text-sm flex items-center justify-center gap-2">
        View Membership Plans <i class="fas fa-arrow-right"></i>
      </a>
      <a href="#about" class="w-full sm:w-auto border-2 border-white/30 text-white px-10 py-4 font-bold uppercase tracking-widest text-sm hover:border-gym-orange hover:text-gym-orange transition-all flex items-center justify-center gap-2">
        <i class="fas fa-play"></i> Learn More
      </a>
    </div>
  </div>
</section>

<!-- STATS BAND -->
<section class="bg-gym-orange-dark py-12 border-y border-gym-orange/30">
  <div class="container mx-auto px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center text-white">
      <div><div class="font-heading font-black text-5xl md:text-6xl mb-1"><span data-count="1500" data-suffix="+">0+</span></div><div class="text-xs uppercase tracking-[3px] text-orange-200 font-semibold">Active Members</div></div>
      <div><div class="font-heading font-black text-5xl md:text-6xl mb-1"><span data-count="25" data-suffix="+">0+</span></div><div class="text-xs uppercase tracking-[3px] text-orange-200 font-semibold">Expert Trainers</div></div>
      <div><div class="font-heading font-black text-5xl md:text-6xl mb-1"><span data-count="50" data-suffix="+">0+</span></div><div class="text-xs uppercase tracking-[3px] text-orange-200 font-semibold">Weekly Classes</div></div>
      <div><div class="font-heading font-black text-5xl md:text-6xl mb-1"><span data-count="10" data-suffix="yr">0yr</span></div><div class="text-xs uppercase tracking-[3px] text-orange-200 font-semibold">Years of Excellence</div></div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-24 bg-gym-dark-2">
  <div class="container mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
      <div class="relative" data-reveal>
        <div class="relative overflow-hidden" style="aspect-ratio:4/3;">
          <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=800&q=80" alt="Gym Interior" class="w-full h-full object-cover">
          <div class="absolute top-6 right-6 bg-gym-orange text-white p-4 text-center"><div class="font-heading font-black text-3xl leading-none">10+</div><div class="text-xs uppercase tracking-widest font-semibold">Years</div></div>
          <div class="absolute inset-0 border-2 border-gym-orange/30 pointer-events-none"></div>
        </div>
        <div class="absolute -bottom-4 -left-4 w-24 h-24 border-l-4 border-b-4 border-gym-orange opacity-40"></div>
        <div class="absolute -top-4 -right-4 w-24 h-24 border-r-4 border-t-4 border-gym-orange opacity-40"></div>
      </div>
      <div data-reveal>
        <div class="text-gym-orange text-xs font-bold uppercase tracking-[4px] mb-4 flex items-center gap-3"><span class="w-8 h-0.5 bg-gym-orange"></span> About PowerGym</div>
        <h2 class="font-heading font-black text-white mb-6 leading-tight" style="font-size:clamp(2.5rem,5vw,4rem);">WHY CHOOSE<br><span class="text-gradient">POWERGYM?</span></h2>
        <p class="text-gray-400 text-base leading-relaxed mb-8">Founded in 2015, PowerGym has grown to be the most comprehensive fitness facility in the city. We don't just offer equipment — we offer a complete transformation experience backed by science and passion.</p>
        <div class="space-y-4 mb-10">
          <?php foreach([['fa-clock','24/7 Access','Open all day, every day. Train on your schedule.'],['fa-user-shield','Certified Trainers','Expert coaches dedicated to your progress.'],['fa-dumbbell','Premium Equipment','Latest cardio, strength and functional gear.'],['fa-shower','Full Amenities','Lockers, showers, juice bar and more.']] as $f): ?>
          <div class="flex items-start gap-4 group">
            <div class="w-10 h-10 bg-gym-orange/10 border border-gym-orange/30 flex items-center justify-center flex-shrink-0 group-hover:bg-gym-orange group-hover:border-gym-orange transition-all duration-300">
              <i class="fas <?php echo $f[0]; ?> text-gym-orange text-sm group-hover:text-white transition-colors"></i>
            </div>
            <div><div class="font-bold text-white text-sm mb-0.5"><?php echo $f[1]; ?></div><div class="text-gray-500 text-xs leading-relaxed"><?php echo $f[2]; ?></div></div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="#plans" class="btn-glow inline-flex items-center gap-3 bg-gym-orange text-white px-8 py-3.5 font-bold uppercase tracking-widest text-sm">Join Now <i class="fas fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- PLANS -->
<section id="plans" class="py-24" style="background:#0f0f0f;">
  <div class="container mx-auto px-6">
    <div class="text-center mb-16" data-reveal>
      <div class="text-gym-orange text-xs font-bold uppercase tracking-[4px] mb-4 flex items-center justify-center gap-3"><span class="w-8 h-0.5 bg-gym-orange"></span> Pricing <span class="w-8 h-0.5 bg-gym-orange"></span></div>
      <h2 class="font-heading font-black text-white mb-4" style="font-size:clamp(2.5rem,6vw,4.5rem);">MEMBERSHIP <span class="text-gradient">PLANS</span></h2>
      <p class="text-gray-400 text-lg max-w-xl mx-auto">Choose the perfect plan. No hidden fees, no contracts.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php $pi=0; foreach($data['plans'] as $plan): $pop=($pi==1); $pi++; ?>
      <div class="relative <?php echo $pop?'border-2 border-gym-orange':'border border-white/10'; ?> bg-gym-dark-4 flex flex-col group hover:border-gym-orange transition-all duration-300" data-reveal>
        <?php if($pop): ?><div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-gym-orange text-white text-[10px] font-black uppercase tracking-[3px] px-4 py-1">Most Popular</div><?php endif; ?>
        <div class="p-8 flex-grow">
          <h3 class="font-heading font-black text-white text-2xl uppercase tracking-wide mb-2"><?php echo $plan->name; ?></h3>
          <div class="flex items-end gap-1 mb-6"><span class="font-heading font-black text-gym-orange text-5xl">$<?php echo $plan->amount; ?></span><span class="text-gray-500 text-sm mb-2">/ <?php echo $plan->duration_months; ?> mo</span></div>
          <div class="h-px bg-white/10 mb-6"></div>
          <p class="text-gray-400 text-sm leading-relaxed mb-6"><?php echo $plan->description; ?></p>
          <ul class="space-y-3">
            <li class="flex items-center gap-3 text-sm text-gray-300"><i class="fas fa-check text-gym-orange text-xs w-4"></i> Free Consultation</li>
            <li class="flex items-center gap-3 text-sm text-gray-300"><i class="fas fa-check text-gym-orange text-xs w-4"></i> 24/7 Access</li>
            <li class="flex items-center gap-3 text-sm text-gray-300"><i class="fas fa-check text-gym-orange text-xs w-4"></i> All Group Classes</li>
            <?php if($plan->duration_months>=3): ?><li class="flex items-center gap-3 text-sm text-gray-300"><i class="fas fa-check text-gym-orange text-xs w-4"></i> Personal Trainer</li><?php endif; ?>
          </ul>
        </div>
        <div class="p-8 pt-0">
          <a href="<?php echo URLROOT; ?>/users/login" class="block w-full text-center py-3.5 font-bold uppercase tracking-widest text-sm transition-all duration-300 <?php echo $pop?'bg-gym-orange text-white hover:bg-gym-orange-dark btn-glow':'border border-white/20 text-white hover:border-gym-orange hover:text-gym-orange'; ?>">Get Started</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TRAINERS -->
<section id="trainers" class="py-24 bg-gym-dark-2">
  <div class="container mx-auto px-6">
    <div class="text-center mb-16" data-reveal>
      <div class="text-gym-orange text-xs font-bold uppercase tracking-[4px] mb-4 flex items-center justify-center gap-3"><span class="w-8 h-0.5 bg-gym-orange"></span> The Team <span class="w-8 h-0.5 bg-gym-orange"></span></div>
      <h2 class="font-heading font-black text-white mb-4" style="font-size:clamp(2.5rem,6vw,4.5rem);">EXPERT <span class="text-gradient">TRAINERS</span></h2>
      <p class="text-gray-400 text-lg max-w-xl mx-auto">World-class coaches invested in your success.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php $imgs=['https://images.unsplash.com/photo-1567013127542-490d757e51fe?w=600&q=80','https://images.unsplash.com/photo-1544717305-2782549b5136?w=600&q=80','https://images.unsplash.com/photo-1594381898411-846e7d193883?w=600&q=80']; $ti=0; foreach($data['trainers'] as $trainer): $img=$imgs[$ti%count($imgs)]; $ti++; ?>
      <div class="group" data-reveal>
        <div class="relative overflow-hidden" style="aspect-ratio:3/4;">
          <img src="<?php echo $img; ?>" alt="<?php echo $trainer->name; ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background:linear-gradient(to top,rgba(0,0,0,.9) 0%,transparent 60%);"></div>
          <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
            <p class="text-gray-300 text-sm mb-3 italic"><?php echo substr($trainer->bio,0,80); ?>...</p>
            <div class="flex gap-3">
              <a href="#" class="w-8 h-8 bg-gym-orange/80 flex items-center justify-center text-white text-xs hover:bg-gym-orange transition"><i class="fab fa-instagram"></i></a>
              <a href="#" class="w-8 h-8 bg-gym-orange/80 flex items-center justify-center text-white text-xs hover:bg-gym-orange transition"><i class="fab fa-linkedin"></i></a>
            </div>
          </div>
          <div class="absolute top-0 left-0 w-12 h-1 bg-gym-orange"></div>
          <div class="absolute top-0 left-0 w-1 h-12 bg-gym-orange"></div>
        </div>
        <div class="bg-gym-dark-4 border border-white/10 p-5 group-hover:border-gym-orange/50 transition-colors">
          <h3 class="font-heading font-bold text-white text-xl uppercase tracking-wide"><?php echo $trainer->name; ?></h3>
          <p class="text-gym-orange text-xs font-bold uppercase tracking-widest mt-1 mb-2"><?php echo $trainer->specialty; ?></p>
          <div class="flex items-center gap-2 text-gray-500 text-xs"><i class="fas fa-medal text-gym-orange/70"></i> <?php echo $trainer->experience_years; ?> Years Exp.</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<section class="relative py-20 overflow-hidden" style="background:linear-gradient(135deg,#7c2d12,#ea580c,#f97316);">
  <div class="absolute inset-0 opacity-10" style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920&q=80');background-size:cover;"></div>
  <div class="relative container mx-auto px-6 text-center text-white" data-reveal>
    <h2 class="font-heading font-black mb-4" style="font-size:clamp(2rem,6vw,4.5rem);">START YOUR TRANSFORMATION TODAY</h2>
    <p class="text-orange-100 text-lg mb-8 max-w-xl mx-auto">Join over 1,500 members already crushing their goals at PowerGym.</p>
    <a href="#plans" class="inline-flex items-center gap-3 bg-white text-gym-orange-dark px-10 py-4 font-black uppercase tracking-widest text-sm hover:bg-gray-100 transition">View Plans <i class="fas fa-arrow-right"></i></a>
  </div>
</section>

<!-- GALLERY -->
<section id="gallery" class="py-24" style="background:#0a0a0a;">
  <div class="container mx-auto px-6">
    <div class="text-center mb-16" data-reveal>
      <div class="text-gym-orange text-xs font-bold uppercase tracking-[4px] mb-4 flex items-center justify-center gap-3"><span class="w-8 h-0.5 bg-gym-orange"></span> Gallery <span class="w-8 h-0.5 bg-gym-orange"></span></div>
      <h2 class="font-heading font-black text-white mb-4" style="font-size:clamp(2.5rem,6vw,4.5rem);">OUR <span class="text-gradient">FACILITIES</span></h2>
      <p class="text-gray-400 text-lg max-w-xl mx-auto">Premium tools for premium results.</p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3" data-reveal>
      <div class="relative overflow-hidden group" style="grid-row:span 2;">
        <img src="https://images.unsplash.com/photo-1540497077202-7c8a3999166f?w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" style="min-height:300px;">
        <div class="absolute inset-0 bg-gym-orange/0 group-hover:bg-gym-orange/20 transition flex items-center justify-center"><i class="fas fa-expand text-white opacity-0 group-hover:opacity-100 transition text-2xl"></i></div>
      </div>
      <div class="relative overflow-hidden group"><img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600&q=80" class="w-full h-48 object-cover group-hover:scale-110 transition duration-700"><div class="absolute inset-0 bg-gym-orange/0 group-hover:bg-gym-orange/20 transition"></div></div>
      <div class="relative overflow-hidden group col-span-2"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&q=80" class="w-full h-48 object-cover group-hover:scale-110 transition duration-700"><div class="absolute inset-0 bg-gym-orange/0 group-hover:bg-gym-orange/20 transition"></div></div>
      <div class="relative overflow-hidden group"><img src="https://images.unsplash.com/photo-1581009146145-b5ef03a7403f?w=600&q=80" class="w-full h-48 object-cover group-hover:scale-110 transition duration-700"><div class="absolute inset-0 bg-gym-orange/0 group-hover:bg-gym-orange/20 transition"></div></div>
      <div class="relative overflow-hidden group col-span-2"><img src="https://images.unsplash.com/photo-1574680096145-d05b474e2155?w=800&q=80" class="w-full h-48 object-cover group-hover:scale-110 transition duration-700"><div class="absolute inset-0 bg-gym-orange/0 group-hover:bg-gym-orange/20 transition"></div></div>
    </div>
  </div>
</section>

<?php require APPROOT . '/views/inc/footer.php'; ?>
