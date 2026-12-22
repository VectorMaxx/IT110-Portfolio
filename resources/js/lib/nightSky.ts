// Draws the stars, light streaks and glowing waves behind the public portfolio.

type Point = [x: number, y: number];

// The same seed always gives the same sky, so stars stay put when resizing.
function createRandom(seed: number): () => number {
    return () => {
        seed = (seed * 16807) % 2147483647;

        return seed / 2147483647;
    };
}

// Finds the height of a smooth curve that passes through every point.
function curveAt(points: Point[], position: number): number {
    // Stay between the first and last point.
    const x = Math.min(Math.max(position, points[0][0]), 1);
    const next = Math.max(
        points.findIndex((point) => point[0] >= x),
        1,
    );
    const [x1, y1] = points[next - 1];
    const [x2, y2] = points[next];
    const before = points[next - 2] ?? points[next - 1];
    const after = points[next + 1] ?? points[next];
    const t = (x - x1) / (x2 - x1);
    const slope1 = ((y2 - before[1]) / (x2 - before[0])) * (x2 - x1);
    const slope2 = ((after[1] - y1) / (after[0] - x1)) * (x2 - x1);

    return (
        (2 * t ** 3 - 3 * t ** 2 + 1) * y1 +
        (t ** 3 - 2 * t ** 2 + t) * slope1 +
        (-2 * t ** 3 + 3 * t ** 2) * y2 +
        (t ** 3 - t ** 2) * slope2
    );
}

function drawGlow(
    context: CanvasRenderingContext2D,
    x: number,
    y: number,
    radius: number,
    strength: number,
): void {
    const glow = context.createRadialGradient(x, y, 0, x, y, radius);
    glow.addColorStop(0, `rgba(225, 244, 255, ${strength})`);
    glow.addColorStop(0.12, `rgba(120, 196, 255, ${strength * 0.6})`);
    glow.addColorStop(0.45, `rgba(40, 120, 255, ${strength * 0.16})`);
    glow.addColorStop(1, 'rgba(20, 80, 220, 0)');
    context.fillStyle = glow;
    context.fillRect(x - radius, y - radius, radius * 2, radius * 2);
}

function drawStars(
    context: CanvasRenderingContext2D,
    width: number,
    height: number,
    random: () => number,
): void {
    const count = Math.round((width * height) / 2400);

    for (let i = 0; i < count; i++) {
        const size = 0.3 + random() ** 3 * 1.1;
        context.fillStyle = `rgba(${150 + random() * 90}, 210, 255, ${0.15 + random() * 0.6})`;
        context.beginPath();
        context.arc(random() * width, random() * height, size, 0, Math.PI * 2);
        context.fill();
    }

    for (let i = 0; i < count / 70; i++) {
        drawGlow(context, random() * width, random() * height, 9, 0.9);
    }
}

function drawStreak(
    context: CanvasRenderingContext2D,
    from: Point,
    to: Point,
    strength: number,
): void {
    const line = context.createLinearGradient(...from, ...to);
    line.addColorStop(0, 'rgba(70, 150, 255, 0)');
    line.addColorStop(0.5, `rgba(120, 195, 255, ${strength})`);
    line.addColorStop(1, 'rgba(70, 150, 255, 0)');
    context.strokeStyle = line;
    context.lineWidth = 1;
    context.beginPath();
    context.moveTo(...from);
    context.lineTo(...to);
    context.stroke();
    drawGlow(
        context,
        (from[0] + to[0]) / 2,
        (from[1] + to[1]) / 2,
        14,
        strength,
    );
}

// A wave is many thin lines that spread apart and meet again at `focus`.
function drawWave(
    context: CanvasRenderingContext2D,
    width: number,
    points: Point[],
    options: { focus: number; spread: number; strength: number },
    random: () => number,
): void {
    const { focus, spread, strength } = options;
    const step = Math.max(width / 120, 6);

    const trace = (offset: (progress: number) => number): void => {
        context.beginPath();

        for (let x = -step; x <= width + step; x += step) {
            const progress = x / width;
            context.lineTo(x, curveAt(points, progress) + offset(progress));
        }

        context.stroke();
    };

    // Soft light around the wave.
    for (let size = 110; size > 4; size *= 0.8) {
        context.lineWidth = size;
        context.strokeStyle = `rgba(20, 95, 235, ${strength * 0.022})`;
        trace(() => 0);
    }

    for (let i = 0; i < 34; i++) {
        const side = (random() + random() - 1) * spread;
        const phase = random() * Math.PI * 2;
        const speed = 3 + random() * 5;
        const start = random() * 0.35;
        const line = context.createLinearGradient(0, 0, width, 0);
        const light = strength * (0.1 + random() * 0.34);
        line.addColorStop(0, 'rgba(50, 130, 255, 0)');
        line.addColorStop(start, `rgba(50, 135, 255, ${light * 0.5})`);
        line.addColorStop(focus, `rgba(130, 210, 255, ${light})`);
        line.addColorStop(1 - start * 0.4, `rgba(50, 135, 255, ${light})`);
        line.addColorStop(1, `rgba(50, 130, 255, ${light * 0.3})`);
        context.strokeStyle = line;
        context.lineWidth = 0.5 + random() * 0.8;
        trace((progress) => {
            const open = Math.min(Math.abs(progress - focus) * 2.6, 1);

            return (
                side * open +
                Math.sin(progress * speed + phase) * spread * 0.22 * open
            );
        });
    }

    // Dust that follows the wave.
    for (let i = 0; i < width / 5; i++) {
        const progress = random();
        const height = (random() + random() + random() - 1.5) * spread * 1.6;
        context.fillStyle = `rgba(140, 210, 255, ${strength * random() * 0.8})`;
        context.fillRect(
            progress * width,
            curveAt(points, progress) + height,
            1.2,
            1.2,
        );
    }

    drawGlow(context, focus * width, curveAt(points, focus), 150, strength);
}

export function drawNightSky(
    canvas: HTMLCanvasElement,
    heroHeight: number,
): void {
    const context = canvas.getContext('2d');
    const width = canvas.clientWidth;
    const height = canvas.clientHeight;

    if (!context || width === 0 || height === 0) {
        return;
    }

    // Stay sharp on high-resolution screens without using too much memory.
    const scale = Math.min(
        window.devicePixelRatio,
        2,
        Math.sqrt(12_000_000 / (width * height)),
    );
    canvas.width = width * scale;
    canvas.height = height * scale;
    context.scale(scale, scale);
    // Overlapping lights get brighter instead of covering each other.
    context.globalCompositeOperation = 'lighter';

    const random = createRandom(110);
    const at = (x: number, y: number): Point => [x * width, y * heroHeight];

    drawStars(context, width, height, random);

    drawStreak(context, at(0.62, 0.52), at(1.02, 0.12), 0.75);
    drawStreak(context, at(0.7, 0.42), at(1.08, 0.08), 0.4);
    drawStreak(context, at(0.66, 0.6), at(1.04, 0.24), 0.35);
    drawStreak(context, at(0.05, 0.34), at(0.2, 0.17), 0.6);
    drawStreak(context, at(0.1, 0.13), at(0.21, 0.01), 0.3);

    const wave = (heights: number[], offset = 0): Point[] =>
        heights.map((value, index) => [
            index / (heights.length - 1),
            value * heroHeight + offset,
        ]);

    drawWave(
        context,
        width,
        wave([0.77, 0.79, 0.88, 0.94, 0.86, 0.82, 0.73]),
        { focus: 0.44, spread: 46, strength: 0.9 },
        random,
    );
    drawWave(
        context,
        width,
        wave([0.88, 0.9, 0.91, 0.94, 0.94, 0.88, 0.8]),
        { focus: 0.93, spread: 40, strength: 0.6 },
        random,
    );
    // A quieter wave that passes behind the project cards.
    drawWave(
        context,
        width,
        wave([1, 1.02, 1.05, 1.06, 1.04, 1, 0.97], 330),
        { focus: 0.04, spread: 60, strength: 0.4 },
        random,
    );
}
