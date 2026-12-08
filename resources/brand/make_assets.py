"""Builds transparent logo + PWA icons from the original navy-background JPG.

Usage: python -I make_assets.py <brand_dir> <public_dir>
"""
import sys
from pathlib import Path
from PIL import Image

brand = Path(sys.argv[1])
public = Path(sys.argv[2])
src = Image.open(brand / "logo-original.jpg").convert("RGB")
W, H = src.size

# Background colour = median of the corner pixels
corners = [src.getpixel((x, y)) for x in (2, W - 3) for y in (2, H - 3)]
B = tuple(sorted(c[i] for c in corners)[len(corners) // 2] for i in range(3))
print("background", B)


def color_to_alpha(px):
    """GIMP-style colour-to-alpha against background B."""
    # The logo is lighter than the navy in every channel, so only the "brighter" branch counts;
    # darker pixels are JPEG noise.
    a = 0.0
    for c, b in zip(px, B):
        if c > b:
            a = max(a, (c - b) / (255 - b))
    if a < 0.10:
        return (0, 0, 0, 0)
    fg = tuple(max(0, min(255, round((c - b) / a + b))) for c, b in zip(px, B))
    # Tighten the edge ramp so faint noise disappears and solid areas stay solid
    a2 = max(0.0, min(1.0, (a - 0.10) / 0.45))
    return fg + (round(a2 * 255),)


out = Image.new("RGBA", src.size)
out.putdata([color_to_alpha(p) for p in src.get_flattened_data()])
bbox = out.getchannel("A").point(lambda v: 255 if v > 20 else 0).getbbox()
logo = out.crop(bbox)
# Upscale 2x for crisper PDF output
logo = logo.resize((logo.width * 2, logo.height * 2), Image.LANCZOS)
logo.save(public / "logo.png")
print("logo", logo.size)

# Symbol only (the "PC" mark is left of the text): find the gap between mark and text
alpha = out.crop(bbox).getchannel("A")
cols = [any(alpha.getpixel((x, y)) > 40 for y in range(alpha.height)) for x in range(alpha.width)]
gap_start = None
run = 0
for x, filled in enumerate(cols):
    if not filled:
        run += 1
        if run >= 6 and x > alpha.width * 0.15:
            gap_start = x - run + 1
            break
    else:
        run = 0
mark_box = (bbox[0], bbox[1], bbox[0] + (gap_start or alpha.width // 3), bbox[3])
mark = out.crop(mark_box)
mark = mark.crop(mark.getchannel("A").point(lambda v: 255 if v > 20 else 0).getbbox())


def icon(size, pad_ratio, name):
    canvas = Image.new("RGBA", (size, size), B + (255,))
    target = int(size * (1 - 2 * pad_ratio))
    scale = target / max(mark.size)
    m = mark.resize((max(1, int(mark.width * scale)), max(1, int(mark.height * scale))), Image.LANCZOS)
    canvas.alpha_composite(m, ((size - m.width) // 2, (size - m.height) // 2))
    canvas.convert("RGB").save(public / name)


icon(192, 0.16, "icon-192.png")
icon(512, 0.16, "icon-512.png")
icon(512, 0.26, "icon-maskable-512.png")
icon(180, 0.16, "apple-touch-icon.png")
icon(64, 0.10, "favicon.png")
print("bg hex", "#%02x%02x%02x" % B)
