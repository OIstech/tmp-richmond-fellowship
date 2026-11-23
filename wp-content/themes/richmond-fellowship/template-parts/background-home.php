<?php
/**
 * Decorative homepage background: colour washes, curves, dotted arcs and petals.
 *
 * @package richmond-fellowship
 */

?>
		<!-- Decorative background (sits behind all content): soft colour washes, flowing curves, dotted arcs, petals -->
		<div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-0">

			<!-- Layer 1: soft watercolour washes -->
			<div class="bg-blob absolute -top-24 -left-32 w-[520px] h-[520px] rounded-full bg-primary-fixed/50 blur-3xl"></div>
			<div class="bg-blob bg-blob--slow absolute top-[18%] -right-40 w-[560px] h-[560px] rounded-full bg-tertiary-fixed/60 blur-3xl"></div>
			<div class="bg-blob absolute top-[42%] -left-48 w-[640px] h-[640px] rounded-full bg-secondary-fixed/60 blur-3xl"></div>
			<div class="bg-blob bg-blob--slow absolute top-[66%] right-[8%] w-[420px] h-[420px] rounded-full bg-primary-fixed/40 blur-3xl"></div>
			<div class="bg-blob absolute bottom-[-10%] left-[30%] w-[600px] h-[600px] rounded-full bg-tertiary-fixed/50 blur-3xl"></div>

			<!-- Layer 2: flowing curves (varied weight, some dashed) -->
			<svg class="absolute left-0 top-[6%] w-full h-[220px]" viewBox="0 0 1440 220" preserveAspectRatio="none" fill="none">
				<path d="M-20 60 C 220 180, 480 20, 760 110 S 1200 200, 1460 70" stroke="#a9d0e6" stroke-opacity="0.22" stroke-width="1.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
			</svg>
			<svg class="absolute left-0 top-[22%] w-full h-[260px]" viewBox="0 0 1440 260" preserveAspectRatio="none" fill="none">
				<path d="M-20 170 C 240 40, 460 250, 760 140 S 1220 30, 1460 120" stroke="#f6b8a5" stroke-opacity="0.22" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
				<path d="M-20 200 C 260 80, 480 270, 780 170 S 1240 70, 1460 150" stroke="#f6b8a5" stroke-opacity="0.12" stroke-width="1" stroke-dasharray="2 9" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
			</svg>
			<svg class="absolute left-0 top-[40%] w-full h-[240px]" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="none">
				<path d="M-20 40 C 300 60, 500 220, 820 120 S 1260 10, 1460 160" stroke="#b4d6bc" stroke-opacity="0.18" stroke-width="1.5" stroke-dasharray="14 10" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
			</svg>
			<svg class="absolute left-0 top-[58%] w-full h-[300px]" viewBox="0 0 1440 300" preserveAspectRatio="none" fill="none">
				<path d="M-20 90 C 300 250, 620 20, 900 170 S 1300 260, 1460 140" stroke="#b4d6bc" stroke-opacity="0.22" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
				<path d="M-20 120 C 320 280, 640 50, 920 200 S 1320 290, 1460 170" stroke="#b4d6bc" stroke-opacity="0.12" stroke-width="1" stroke-dasharray="2 9" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
			</svg>
			<svg class="absolute left-0 top-[78%] w-full h-[240px]" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="none">
				<path d="M-20 160 C 260 40, 520 230, 800 100 S 1200 20, 1460 180" stroke="#a9d0e6" stroke-opacity="0.2" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
			</svg>
			<svg class="absolute left-0 top-[92%] w-full h-[200px]" viewBox="0 0 1440 200" preserveAspectRatio="none" fill="none">
				<path d="M-20 40 C 240 160, 520 20, 800 120 S 1260 180, 1460 60" stroke="#f6b8a5" stroke-opacity="0.16" stroke-width="1.5" stroke-dasharray="14 10" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
			</svg>

			<!-- Layer 3: dotted arcs and rings -->
			<svg class="absolute right-[-120px] top-[12%] w-[420px] h-[420px]" viewBox="0 0 420 420" fill="none">
				<circle cx="210" cy="210" r="180" stroke="#f6b8a5" stroke-opacity="0.2" stroke-width="1.5" stroke-dasharray="1 10" stroke-linecap="round"/>
				<circle cx="210" cy="210" r="120" stroke="#f6b8a5" stroke-opacity="0.14" stroke-width="1" stroke-dasharray="1 8" stroke-linecap="round"/>
			</svg>
			<svg class="absolute left-[-140px] top-[50%] w-[380px] h-[380px]" viewBox="0 0 380 380" fill="none">
				<circle cx="190" cy="190" r="160" stroke="#b4d6bc" stroke-opacity="0.22" stroke-width="1.5" stroke-dasharray="1 10" stroke-linecap="round"/>
				<circle cx="190" cy="190" r="100" stroke="#b4d6bc" stroke-opacity="0.14" stroke-width="1" stroke-dasharray="1 8" stroke-linecap="round"/>
			</svg>
			<svg class="absolute right-[6%] top-[70%] w-[260px] h-[260px]" viewBox="0 0 260 260" fill="none">
				<circle cx="130" cy="130" r="110" stroke="#a9d0e6" stroke-opacity="0.22" stroke-width="1.5" stroke-dasharray="1 10" stroke-linecap="round"/>
			</svg>

			<!-- Layer 4: scattered petals, leaves and seeds -->
			<svg class="absolute left-[9%] top-[14%] w-[44px] h-[44px] bg-float" viewBox="0 0 44 44" fill="none">
				<path d="M22 4 C 32 12, 32 30, 22 40 C 12 30, 12 12, 22 4 Z" fill="#f6b8a5" fill-opacity="0.28"/>
			</svg>
			<svg class="absolute right-[14%] top-[32%] w-[36px] h-[36px] bg-float bg-float--slow" viewBox="0 0 44 44" fill="none">
				<path d="M22 4 C 32 12, 32 30, 22 40 C 12 30, 12 12, 22 4 Z" fill="#b4d6bc" fill-opacity="0.32" transform="rotate(35 22 22)"/>
			</svg>
			<svg class="absolute left-[22%] top-[47%] w-[52px] h-[52px] bg-float" viewBox="0 0 52 52" fill="none">
				<path d="M8 44 C 10 20, 26 8, 46 8 C 44 30, 30 44, 8 44 Z" stroke="#b4d6bc" stroke-opacity="0.4" stroke-width="1.5" stroke-linejoin="round"/>
				<path d="M8 44 C 20 32, 30 22, 46 8" stroke="#b4d6bc" stroke-opacity="0.3" stroke-width="1" stroke-linecap="round"/>
			</svg>
			<svg class="absolute right-[26%] top-[54%] w-[30px] h-[30px] bg-float bg-float--slow" viewBox="0 0 44 44" fill="none">
				<path d="M22 4 C 32 12, 32 30, 22 40 C 12 30, 12 12, 22 4 Z" fill="#a9d0e6" fill-opacity="0.32" transform="rotate(-25 22 22)"/>
			</svg>
			<svg class="absolute left-[6%] top-[76%] w-[40px] h-[40px] bg-float" viewBox="0 0 44 44" fill="none">
				<path d="M22 4 C 32 12, 32 30, 22 40 C 12 30, 12 12, 22 4 Z" fill="#f6b8a5" fill-opacity="0.24" transform="rotate(60 22 22)"/>
			</svg>
			<svg class="absolute right-[10%] top-[88%] w-[48px] h-[48px] bg-float bg-float--slow" viewBox="0 0 52 52" fill="none">
				<path d="M8 44 C 10 20, 26 8, 46 8 C 44 30, 30 44, 8 44 Z" stroke="#f6b8a5" stroke-opacity="0.4" stroke-width="1.5" stroke-linejoin="round" transform="rotate(180 26 26)"/>
				<path d="M8 44 C 20 32, 30 22, 46 8" stroke="#f6b8a5" stroke-opacity="0.3" stroke-width="1" stroke-linecap="round" transform="rotate(180 26 26)"/>
			</svg>
			<!-- seeds -->
			<span class="absolute left-[16%] top-[9%] w-2 h-2 rounded-full bg-primary-fixed-dim/40"></span>
			<span class="absolute left-[34%] top-[27%] w-1.5 h-1.5 rounded-full bg-tertiary-fixed-dim/50"></span>
			<span class="absolute right-[20%] top-[20%] w-2.5 h-2.5 rounded-full bg-secondary-fixed-dim/40"></span>
			<span class="absolute right-[38%] top-[44%] w-1.5 h-1.5 rounded-full bg-primary-fixed-dim/40"></span>
			<span class="absolute left-[12%] top-[60%] w-2 h-2 rounded-full bg-tertiary-fixed-dim/45"></span>
			<span class="absolute left-[44%] top-[72%] w-1.5 h-1.5 rounded-full bg-secondary-fixed-dim/50"></span>
			<span class="absolute right-[16%] top-[80%] w-2 h-2 rounded-full bg-primary-fixed-dim/35"></span>
			<span class="absolute left-[28%] top-[95%] w-2.5 h-2.5 rounded-full bg-tertiary-fixed-dim/40"></span>
		</div>
