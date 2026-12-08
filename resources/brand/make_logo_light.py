import sys
from PIL import Image
im = Image.open(sys.argv[1]).convert("RGBA")
navy = (11, 27, 63)
px = []
for r, g, b, a in im.get_flattened_data():
    if a == 0:
        px.append((0, 0, 0, 0)); continue
    # whitish parts (made for a navy background) become navy; cyan parts are slightly deepened
    w = max(0.0, min(1.0, (min(r, g, b) - 150) / 90))
    cr = (int(r * 0.30), int(g * 0.62), int(b * 0.86))
    px.append(tuple(round(cr[i] * (1 - w) + navy[i] * w) for i in range(3)) + (a,))
out = Image.new("RGBA", im.size); out.putdata(px)
out = out.crop(out.getchannel("A").point(lambda v: 255 if v > 20 else 0).getbbox())
out.thumbnail((int(sys.argv[3]) if len(sys.argv) > 3 else 360, 400), Image.LANCZOS)
out.save(sys.argv[2], optimize=True)
print(im.size, out.size)
