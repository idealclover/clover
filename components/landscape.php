<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<svg viewBox="0 0 330 200" preserveAspectRatio="xMaxYMax slice" aria-hidden="true">
<?php if ($slug === 'blog'): ?>
    <path fill="#88c3eb" d="M0 184l200-56 130 23v49H0"/>
    <path fill="#629fcf" d="M64 200l166-47 100 20v27"/>
    <g class="float">
        <path fill="#314962" d="M144 135l20-88q2-9 13-9h121q11 0 9 12l-20 88z"/>
        <path fill="#17364e" d="M155 128l18-80h124l-18 80z"/>
        <g fill="none" stroke-linejoin="round" stroke-linecap="round" stroke-width="6">
            <path stroke="#84dfbd" d="M210 74l-18 14 12 13m41-27 13 14-19 13"/>
            <path stroke="#ffda83" d="M235 65l-20 45"/>
            <path class="cursor" stroke="#fff" d="M253 107h13"/>
        </g>
        <path fill="#e9f7ff" d="M144 135h143l-62 25H74z"/><path fill="#487499" d="M74 160h151l62-25v7l-61 26H82q-8 0-8-8"/>
        <path fill="#afd4eb" d="M152 139h109l-27 10H124z"/>
    </g>
    <use href="#spark" x="127" y="94" fill="white"/><use href="#spark" x="317" y="126" fill="#fff4a8"/>
<?php elseif ($slug === 'testing'): ?>
    <circle cx="235" cy="152" r="127" fill="#ffc17d"/><circle cx="235" cy="152" r="92" fill="#ffad67"/>
    <g transform="translate(139 63) rotate(-9 78 58)">
        <path fill="#324660" d="M16 17h22l10-16h54l11 16h26q16 0 16 16v65q0 16-16 16H16q-16 0-16-16V33q0-16 16-16"/>
        <path fill="#f9f1db" d="M0 41h155v51H0z"/>
        <rect x="9" y="9" width="23" height="9" rx="3" fill="#f47a54"/>
        <circle cx="81" cy="66" r="45" fill="#66879a"/><circle cx="81" cy="66" r="39" fill="#1d354b"/>
        <g class="lens"><circle cx="81" cy="66" r="27" fill="#40778b"/><circle cx="81" cy="66" r="18" fill="#19344f"/><circle cx="71" cy="53" r="8" fill="#b4e8e4"/></g>
        <rect x="120" y="25" width="22" height="10" rx="3" fill="#fff5c7"/>
    </g>
    <use class="flash" href="#spark" x="280" y="41" fill="#fff"/>
<?php elseif ($slug === 'thinking'): ?>
    <g fill="#fff6cd">
        <?php for ($n=1; $n<=27; $n++): ?><circle cx="<?php echo 92+($n*83)%235; ?>" cy="<?php echo 12+($n*49)%116; ?>" r="<?php echo .5+$n%3*.38; ?>"/><?php endfor; ?>
        <circle class="moon" cx="226" cy="59" r="24"/><use href="#spark" x="144" y="80"/>
        <path class="comet" d="M185 49l72-26-69 29z"/>
    </g>
    <path fill="#678ca4" d="M0 179L95 135l25 2 63-52 46 39 66-46 35 27v95H0Z"/>
    <path fill="#cbdfdf" d="M139 122l44-37 36 31-28-14 3 10-15-9-11 13 1-9Z M255 106l40-28 28 22-27-10-9 12-2-7Z"/>
    <path fill="#346174" d="M0 152Q130 170 330 114v86H0Z"/>
    <defs><path id="tree" fill="#142f43" d="M0 0l-5 12 2-1-6 12 5-2-8 15h24L4 21l5 2-6-12 2 1Z"/></defs>
    <g class="forest"><path fill="#142f43" d="M0 173Q186 198 330 137v80H0Z"/>
    <?php for ($n=0; $n<24; $n++): ?><use href="#tree" transform="translate(<?php echo 94+$n*11; ?> <?php echo 160-$n*1.9-($n*13)%20; ?>) scale(<?php echo .72+$n%4*.14; ?>)"/><?php endfor; ?></g>
<?php else: ?>
    <path fill="#9edeb3" d="M0 204Q195 128 330 142v65Z"/>
    <path fill="#73c99b" d="M33 204Q221 191 330 147v58Z"/>
    <g class="stems">
        <path d="M164 218Q235 149 239 78 M188 197Q190 141 133 134 M238 212Q249 176 309 140" fill="none" stroke="#279563" stroke-width="5"/>
        <defs><g id="sprig" fill="#38a977"><?php foreach ([0,90,180,270] as $angle): ?><g transform="rotate(<?php echo $angle; ?>)"><use href="#petal"/><path fill="#63c78c" d="M0 0C-6-3-25-18-14-29Q-8-35 0-29Z"/><path fill="none" stroke="#bfedb8" stroke-width="1.5" d="M-12-21Q-6-21 0-14Q6-21 12-21"/></g><?php endforeach; ?></g></defs>
        <use href="#sprig" transform="translate(238 78) rotate(22) scale(1.85)"/><use href="#sprig" transform="translate(133 134) rotate(-25) scale(1.18)"/><use href="#sprig" transform="translate(309 140) rotate(37) scale(1.38)"/>
    </g>
    <use href="#spark" x="145" y="64" fill="#edb948"/><use href="#spark" x="259" y="140" fill="white"/>
<?php endif; ?>
</svg>
