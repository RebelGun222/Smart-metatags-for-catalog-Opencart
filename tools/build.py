#!/usr/bin/env python3
"""Build a .ocmod.zip archive for OpenCart 3."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

ROOT = Path(__file__).resolve().parents[1]
SOURCE = ROOT / "src" / "upload"
DIST = ROOT / "dist"
DIST.mkdir(exist_ok=True)
TARGET = DIST / "smart_metatags_oc3_v0.1.0.ocmod.zip"
with ZipFile(TARGET, "w", ZIP_DEFLATED) as z:
    for src in sorted(SOURCE.rglob("*")):
        if src.is_file():
            z.write(src, (Path("upload") / src.relative_to(SOURCE)).as_posix())
print(TARGET)
