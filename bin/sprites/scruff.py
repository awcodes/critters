"""
Make a scruffier variant of an installed creature strip.

    python bin/sprites/scruff.py [resources/sprites/sparky-clean.png] [out.png] [--seed N]

Works on the strip's 48 px half-size grid (each grid pixel is 2x2 in the 96 px cell):

1. Pushes jagged fur tufts out through the outline wherever fur meets the edge (top,
   sides and diagonals; never the feet), so the silhouette reads shaggy.
2. Scratches a few dark fur ticks into the orange coat.
3. Dulls the clean cream and lifts contrast in the orange so he looks a bit weathered.

Clothing and accessories (goggles, bandana) are left alone, and the outline colour,
palette size, margins and baseline stay within the sprite format.
"""

import argparse
import colorsys
import zlib

import numpy as np
from PIL import Image

CELL, GRID = 96, 48
INK = np.array((10, 5, 11), np.uint8)
TICK = np.array((103, 47, 31), np.uint8)
DINGY = np.array((206, 178, 146), float)


def is_ink(c):
    return int(c[0]) + int(c[1]) + int(c[2]) < 60


def is_orange(c):
    h, l, s = colorsys.rgb_to_hls(*(c[:3] / 255))
    return 0.01 <= h <= 0.12 and s > 0.45 and 0.25 < l < 0.75


def is_cream(c):
    h, l, s = colorsys.rgb_to_hls(*(c[:3] / 255))
    return l > 0.72 and (s < 0.9 or h < 0.15) and not (c[0] > 215 and c[1] < 185 and c[2] > 140)


def is_fur(c):
    return c[3] > 0 and (is_orange(c) or is_cream(c))


def chance(seed, *key):
    return (zlib.crc32(bytes(str((seed, *key)), 'ascii')) % 1000) / 1000


OUT = [(0, -1), (-1, 0), (1, 0), (-1, -1), (1, -1)]


def tufts(f, seed, density):
    """Pointed fur tufts: a fur core pushed out through the outline, capped with ink."""
    h, w, _ = f.shape
    opaque = f[..., 3] > 0
    ys, xs = np.where(opaque)
    bottom, x0 = ys.max(), xs.min()
    out = f.copy()
    taken = np.zeros((h, w), bool)

    def inside(y, x):
        return 1 <= y < h - 1 and 1 <= x < w - 1

    for y, x in zip(*np.where(opaque)):
        if not is_ink(f[y, x]) or y > bottom - 6:
            continue
        for dx, dy in OUT:
            iy, ix = y - dy, x - dx
            o1 = (y + dy, x + dx)
            if not (inside(*o1) and 0 <= iy < h and 0 <= ix < w):
                continue
            if opaque[o1] or not is_fur(f[iy, ix]):
                continue
            if taken[max(0, y - 2):y + 3, max(0, x - 2):x + 3].any():
                continue
            if chance(seed, x - x0, y // 2, dx, dy) > density:
                continue
            # Tips lean up and back (left: sprites face right).
            lean_x = -1 if dx >= 0 and chance(seed, 'lean', x - x0, y) < 0.5 else 0
            lean_y = -1 if dy == 0 and chance(seed, 'lean', x - x0, y) < 0.5 else 0
            tip = (y + 2 * dy + lean_y, x + 2 * dx + lean_x)
            if not inside(*tip) or opaque[tip]:
                continue
            fur = f[iy, ix]
            out[y, x] = fur
            out[o1] = fur
            # Side outline of the tuft, perpendicular to its direction.
            px, py = (1, 0) if dy else (0, 1)
            for sy, sx in ((o1[0] + py, o1[1] + px), (o1[0] - py, o1[1] - px)):
                if inside(sy, sx) and not opaque[sy, sx] and (sy, sx) != tip:
                    out[sy, sx] = (*INK, 255)
            out[tip] = (*INK, 255)
            taken[y, x] = True
            break

    return out


def ticks(f, seed, density):
    h, w, _ = f.shape
    out = f.copy()
    ys, xs = np.where(f[..., 3] > 0)
    x0, y0 = xs.min(), ys.min()

    for y in range(2, h - 2):
        for x in range(2, w - 2):
            block = f[y - 1:y + 2, x - 1:x + 2]
            if not all(is_orange(block[j, i]) for j in range(3) for i in range(3)):
                continue
            if chance(seed, 'tick', (x - x0) // 1, (y - y0) // 1) < density:
                out[y, x] = (*TICK, 255)
                if chance(seed, 'pair', x, y) < 0.6 and is_orange(f[y - 1, x + 1]):
                    out[y - 1, x + 1] = (*TICK, 255)

    return out


def weather(f):
    out = f.copy()
    for y, x in zip(*np.where(f[..., 3] > 0)):
        c = f[y, x]
        if is_cream(c):
            out[y, x, :3] = np.round(c[:3] * 0.7 + DINGY * 0.3)
        elif is_orange(c):
            h, l, s = colorsys.rgb_to_hls(*(c[:3] / 255))
            l = 0.5 + (l - 0.5) * 1.12 - 0.02
            out[y, x, :3] = np.round(np.array(colorsys.hls_to_rgb(h - 0.006, min(1, max(0, l)), min(1, s))) * 255)

    return out


def scruff(strip, seed=7, tuft_density=0.5, tick_density=0.025):
    big = np.array(strip.convert('RGBA'))
    grid = big[::2, ::2]
    frames = big.shape[1] // CELL
    out = np.zeros_like(grid)

    for i in range(frames):
        f = grid[:, i * GRID:(i + 1) * GRID]
        f = ticks(f, seed, tick_density)
        f = tufts(f, seed, tuft_density)
        f = weather(f)
        out[:, i * GRID:(i + 1) * GRID] = f

    image = Image.fromarray(np.repeat(np.repeat(out, 2, 0), 2, 1))
    alpha = image.getchannel('A')
    rgb = image.convert('RGB').quantize(colors=63, method=Image.Quantize.MEDIANCUT).convert('RGBA')
    rgb.putalpha(alpha)

    return rgb.quantize(colors=64, method=Image.Quantize.FASTOCTREE)


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument('source', nargs='?', default='resources/sprites/sparky-clean.png')
    parser.add_argument('out', nargs='?', default='build/sprites/sparky.png')
    parser.add_argument('--seed', type=int, default=7)
    args = parser.parse_args()
    scruff(Image.open(args.source), args.seed).save(args.out, optimize=True)
    print(args.out)
