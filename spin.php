<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$wheelPrizes = [];
foreach ($prizes as $p) {
    $wheelPrizes[] = [
        'id'    => (int) $p->id,
        'name'  => (string) $p->prize_name,
        'type'  => (string) $p->prize_type,
        'amount'=> (float) $p->amount,
        'image' => !empty($p->image) ? base_url($p->image) : null
    ];
}
?>

<style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 28px 12px;
            color: #f8f5ff;
            background:
                radial-gradient(ellipse at 50% 0%, #1e3155 0%, transparent 45%),
                #080d1c;
            font-family: Inter, Arial, sans-serif;
        }

        .spin-card {
            --gold: #f9d77a;
            width: 100%;
            max-width: 560px;
            margin: 0 auto;
            padding: 28px 22px;
            overflow: hidden;
            position: relative;
            isolation: isolate;
            text-align: center;
            border: 1px solid rgba(249,215,122,.28);
            border-radius: 28px;
            background:
                radial-gradient(ellipse at 50% 32%, #253b67 0%, transparent 45%),
                radial-gradient(ellipse at 10% 90%, #34205c 0%, transparent 42%),
                linear-gradient(145deg, #101a32, #080d1c 70%);
            box-shadow: 0 25px 70px #0009, inset 0 1px #ffffff16;
        }

        .spin-card::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            opacity: .12;
            background-image: radial-gradient(#fff 1px, transparent 1px);
            background-size: 25px 25px;
            pointer-events: none;
        }

        .spin-top, .spin-action, .prize-panel, .spin-footer {
            position: relative;
            z-index: 1;
        }

        .spin-badge {
            display: inline-block;
            padding: 8px 15px;
            border: 1px solid #f9d77a55;
            border-radius: 30px;
            background: #f9d77a0d;
            color: var(--gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .spin-top h1 {
            margin: 16px 0 6px;
            font-size: clamp(32px, 8vw, 49px);
            font-weight: 1000;
            font-style: italic;
            letter-spacing: 2px;
            color: #fff8e5;
            text-shadow: 0 3px 0 #886021, 0 7px 25px #f4c75a35;
        }

        .spin-top h1 span { color: var(--gold); }

        .spin-top p {
            color: #aebbd5;
            font-size: 13px;
            margin: 0;
            letter-spacing: .5px;
        }

        .wheel-scene {
            position: relative;
            margin: 22px auto 18px;
            width: 100%;
            max-width: 390px;
            padding: 10px 8px 24px;
            perspective: 1000px;
        }

        .wheel-glow {
            position: absolute;
            width: 80%;
            aspect-ratio: 1;
            left: 10%;
            top: 5%;
            border-radius: 50%;
            background: #377dff25;
            filter: blur(35px);
        }

        .wheel-platform {
            position: absolute;
            left: 13%;
            right: 13%;
            bottom: 13px;
            height: 24px;
            border-radius: 50%;
            background: #030714;
            box-shadow: 0 10px 0 #26334f, 0 15px 25px #000b;
        }

        .wheel-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 1;
            margin: auto;
            z-index: 1;
            filter: drop-shadow(0 15px 12px #0009);
            transform: rotateX(5deg);
        }

        #wheel {
            position: absolute;
            inset: 3%;
            overflow: hidden;
            border-radius: 50%;
            border: 8px solid #f8d77e;
            outline: 3px solid #81551e;
            box-shadow:
                inset 0 0 0 3px #fff3c0,
                inset 0 0 20px #0008,
                0 0 0 5px #e0a93d,
                0 0 28px #eebc5c30;
            transition: transform 5s cubic-bezier(.12,.75,.12,1);
            transform: rotate(0deg);
            background: #282e49;
        }

        .wheel-label {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 32%;
            margin-left: -16%;
            margin-top: -10px;
            color: #fff;
            font-size: clamp(8px, 2.3vw, 11px);
            font-weight: 800;
            line-height: 1.15;
            text-align: center;
            text-shadow: 0 1px 3px #000;
            overflow-wrap: anywhere;
            pointer-events: none;
        }

        .wheel-label img {
            display: block;
            width: 25px;
            height: 25px;
            object-fit: contain;
            margin: 0 auto 3px;
            filter: drop-shadow(0 2px 2px #0008);
        }

        .pointer {
            position: absolute;
            z-index: 10;
            top: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 42px;
            height: 53px;
            display: flex;
            justify-content: center;
            filter: drop-shadow(0 4px 3px #0009);
        }

        .pointer span {
            display: block;
            width: 35px;
            height: 47px;
            background: linear-gradient(90deg, #a66a18, #fff1ac 45%, #d49b37);
            clip-path: polygon(0 0, 100% 0, 50% 100%);
        }

        .wheel-center {
            position: absolute;
            z-index: 2;
            width: 23%;
            aspect-ratio: 1;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            border: 4px solid #fff0a7;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: radial-gradient(circle at 30% 20%, #5a6786, #17233d 65%, #080e1b);
            box-shadow: 0 0 0 3px #9c6b25, 0 5px 12px #000b;
            color: #ffe8a1;
            line-height: 1.2;
            pointer-events: none;
        }

        .wheel-center span { font-size: clamp(7px, 2vw, 10px); letter-spacing: 1px; }
        .wheel-center b { font-size: clamp(11px, 3vw, 17px); }

        #spinBtn {
            width: min(100%, 290px);
            min-height: 57px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 0 21px;
            margin: 0 auto;
            border: 1px solid #fff0ae;
            border-radius: 15px;
            background: linear-gradient(180deg, #ffeaa1 0%, #e7b84c 48%, #bd8128 100%);
            color: #251708;
            font-size: 15px;
            font-weight: 1000;
            letter-spacing: 1.5px;
            cursor: pointer;
            box-shadow: 0 6px 0 #75491b, 0 12px 25px #e6b34726;
            transition: transform .2s, filter .2s;
        }

        #spinBtn:hover:not(:disabled) { filter: brightness(1.1); transform: translateY(-2px); }
        #spinBtn:active:not(:disabled) { transform: translateY(3px); box-shadow: 0 3px 0 #75491b; }
        #spinBtn:disabled { opacity: .55; cursor: not-allowed; }
        .btn-icon, .btn-arrow { font-size: 20px; }

        #result {
            min-height: 28px;
            margin-top: 18px;
            color: var(--gold);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .prize-panel {
            margin-top: 18px;
            padding: 19px 16px;
            text-align: left;
            border: 1px solid #ffffff12;
            border-radius: 19px;
            background: linear-gradient(145deg, #ffffff0b, #ffffff03);
        }

        .prize-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .section-kicker {
            color: #d6b768;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .prize-heading h3 { margin: 5px 0 0; color: #fff; font-size: 19px; }
        .gift-icon { font-size: 27px; }

        .prize-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .prize-item {
            min-width: 0;
            min-height: 83px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #ffffff12;
            border-radius: 13px;
            background: #0b1223b8;
        }

        .prize-image {
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            overflow: hidden;
            border-radius: 11px;
            background: linear-gradient(145deg, #334261, #18233b);
            font-size: 25px;
        }

        .prize-image img { width: 100%; height: 100%; object-fit: contain; }
        .prize-name { color: #f4f6ff; font-size: 12px; font-weight: 700; line-height: 1.4; overflow-wrap: anywhere; }
        .prize-type { display: block; margin-top: 5px; color: #a5b2cc; font-size: 10px; text-transform: uppercase; letter-spacing: .5px; }

        .spin-footer {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
            color: #8996b0;
            font-size: 9px;
            letter-spacing: .7px;
        }

        @media (max-width: 380px) {
            .spin-card { padding: 23px 12px; }
            .prize-panel { padding: 14px 10px; }
            .prize-grid { gap: 7px; }
            .prize-item { padding: 8px; gap: 7px; }
            .prize-image { flex-basis: 35px; width: 35px; height: 35px; }
        }
    </style>


<div class="spin-card">
    <div class="spin-top">
        <span class="spin-badge">✦ PREMIUM REWARDS</span>
        <h1>SPIN <span>&amp;</span> WIN</h1>
        <p>One spin. Endless possibilities.</p>
    </div>

    <div class="wheel-scene">
        <div class="wheel-glow"></div>
        <div class="wheel-platform"></div>
        <div class="wheel-wrap">
            <div class="pointer"><span></span></div>
            <div id="wheel">
                <div class="wheel-center"><span>LUCKY</span><b>SPIN</b></div>
            </div>
        </div>
    </div>

    <div class="spin-action">
        <button type="button" id="spinBtn" onclick="spinWheel()">
            <span class="btn-icon">✦</span>
            <span>SPIN NOW</span>
            <span class="btn-arrow">➜</span>
        </button>
        <div id="result" aria-live="polite"></div>
    </div>

    <div class="prize-panel">
        <div class="prize-heading">
            <div>
                <span class="section-kicker">EXPLORE THE REWARDS</span>
                <h3>Available Prizes</h3>
            </div>
            <span class="gift-icon">🎁</span>
        </div>
        <div class="prize-grid" id="prizeList"></div>
    </div>

    <div class="spin-footer">
        <span>✦ FAIR PLAY</span>
        <span>✦ EXCITING REWARDS</span>
        <span>✦ GOOD LUCK</span>
    </div>
</div>

<script>
const prizes = <?= json_encode(
    $wheelPrizes,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const wheel = document.getElementById('wheel');
const btn = document.getElementById('spinBtn');
const result = document.getElementById('result');
const list = document.getElementById('prizeList');

let rotation = 0;
let spinning = false;

const colors = [
    '#e94e77', '#5846a8', '#218c9e', '#d99a29',
    '#36966b', '#b74dba', '#5264c9', '#bd623b'
];

const emojis = { cash: '💰', physical: '🎁', custom: '🏆' };

function setupWheel() {
    list.replaceChildren();

    if (!prizes.length) {
        wheel.style.background = '#282e49';
        btn.disabled = true;
        result.textContent = 'No prizes available.';
        return;
    }

    const step = 360 / prizes.length;
    const gradients = prizes.map((p, i) =>
        `${colors[i % colors.length]} ${i * step}deg ${(i + 1) * step}deg`
    );
    wheel.style.background = `conic-gradient(from 0deg, ${gradients.join(',')})`;

    // Labels rotate with the wheel and stay inside each segment.
    const labelRadius = wheel.clientWidth * 0.32;

    prizes.forEach((prize, i) => {
        const centerAngle = i * step + step / 2;
        const label = document.createElement('div');
        label.className = 'wheel-label';
        label.style.transform =
            `rotate(${centerAngle}deg) translateY(-${labelRadius}px) rotate(${-centerAngle}deg)`;

        if (prize.image) {
            const img = document.createElement('img');
            img.src = prize.image;
            img.alt = '';
            img.onerror = () => { img.remove(); };
            label.appendChild(img);
        }

        const name = document.createElement('span');
        name.textContent = prize.name.length > 18
            ? prize.name.slice(0, 16) + '…'
            : prize.name;
        label.appendChild(name);
        wheel.appendChild(label);

        const item = document.createElement('div');
        item.className = 'prize-item';

        const imageBox = document.createElement('div');
        imageBox.className = 'prize-image';

        if (prize.image) {
            const img = document.createElement('img');
            img.src = prize.image;
            img.alt = prize.name;
            img.onerror = () => {
                imageBox.textContent = emojis[prize.type] || '🎁';
            };
            imageBox.appendChild(img);
        } else {
            imageBox.textContent = emojis[prize.type] || '🎁';
        }

        const info = document.createElement('div');
        const nameBox = document.createElement('div');
        nameBox.className = 'prize-name';
        nameBox.textContent = prize.name;

        const typeBox = document.createElement('span');
        typeBox.className = 'prize-type';
        typeBox.textContent = prize.type === 'cash'
            ? 'Cash reward'
            : (prize.type === 'physical' ? 'Physical prize' : 'Special reward');

        info.append(nameBox, typeBox);
        item.append(imageBox, info);
        list.appendChild(item);
    });
}

function spinWheel() {
    if (spinning || !prizes.length) return;

    spinning = true;
    btn.disabled = true;
    result.textContent = 'Good luck!';

    fetch('<?= site_url('user/Orders/play') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: ''
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Spin failed.');
        }
        return data;
    })
    .then(data => {
        const index = prizes.findIndex(p => p.id === Number(data.prize.id));
        if (index < 0) {
            throw new Error('Winning prize is not on the current wheel. Refresh the page.');
        }

        const step = 360 / prizes.length;
        const center = index * step + step / 2;
        const target = (360 - center) % 360;
        rotation += 360 * 6 + ((target - (rotation % 360) + 360) % 360);
        wheel.style.transform = `rotate(${rotation}deg)`;

        window.setTimeout(() => {
            result.textContent = 'Congratulations! You won: ' +
                data.prize.name +
                (data.prize.type === 'cash'
                    ? ' — ₹' + Number(data.prize.amount).toFixed(2)
                    : '');

            spinning = false;
            // Keep disabled: server example allows one spin per day.
            btn.disabled = true;
        }, 5100);
    })
    .catch(error => {
        result.textContent = error.message;
        spinning = false;
        btn.disabled = false;
    });
}

setupWheel();
window.addEventListener('resize', () => {
    // Rebuild labels only while the wheel is not spinning.
    if (!spinning) {
        const currentRotation = wheel.style.transform;
        setupWheel();
        wheel.style.transform = currentRotation;
    }
});
</script>

