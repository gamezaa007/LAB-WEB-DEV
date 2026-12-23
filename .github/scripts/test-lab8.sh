#!/usr/bin/env bash
# ทดสอบ LAB8 บนสำเนาชั่วคราว ไฟล์ใน repo จะไม่ถูกแก้
set -euo pipefail

root="$(cd "$(dirname "$0")/../.." && pwd)"
tmp="$(mktemp -d)"
url="http://127.0.0.1:8088"
cp -r "$root/LAB8" "$tmp/site"

php -S 127.0.0.1:8088 -t "$tmp/site" >"$tmp/server.log" 2>&1 &
server=$!
trap 'kill "$server" 2>/dev/null || true; rm -rf "$tmp"' EXIT
curl -s --noproxy '*' --retry 10 --retry-connrefused --retry-delay 1 -o /dev/null "$url/home.php"

# expect <ชื่อการทดสอบ> <ข้อความที่ต้องเจอ> <ผลลัพธ์จริง>
expect() {
  if [[ "$3" == *"$2"* ]]; then
    echo "ผ่าน: $1"
  else
    echo "ไม่ผ่าน: $1"
    echo "  ต้องเจอ: $2"
    echo "  ได้จริง: $3"
    exit 1
  fi
}
get() { curl -sf --noproxy '*' "$url/$1"; }
upload() { curl -sf --noproxy '*' -F "fileToUpload=@$tmp/$1" "$url/upload.php"; }

echo "hello" > "$tmp/a.txt"
echo "hello" > "$tmp/a.png"
head -c 51200 /dev/zero > "$tmp/limit.txt"
head -c 51201 /dev/zero > "$tmp/big.txt"

expect "home.php ดึงเมนูด้วย include" 'href="gallery.php"' "$(get home.php)"
expect "gallery.php ส่งฟอร์มไป upload.php" 'action="upload.php"' "$(get gallery.php)"
expect "อัปโหลดสำเร็จ" "Upload Successfully" "$(upload a.txt)"
expect "ไฟล์ซ้ำ" "ซ้ำ" "$(upload a.txt)"
expect "ขนาด 50 KB พอดี" "Upload Successfully" "$(upload limit.txt)"
expect "ขนาดเกิน 50 KB" "ไม่เกิน 50 KB" "$(upload big.txt)"
expect "นามสกุลไม่ถูกต้อง" "ต้องเป็นนามสกุล" "$(upload a.png)"

if grep -E 'PHP (Warning|Notice|Fatal|Deprecated)' "$tmp/server.log"; then
  echo "ไม่ผ่าน: มีข้อความเตือนจาก PHP"
  exit 1
fi
echo "ผ่านทุกข้อ"
