// konfirmasi sebelum hapus data
function konfirmasiHapus() {
    return confirm('Yakin ingin menghapus data ini?');
}

// menampilkan preview gambar sebelum diupload
function previewGambar(input) {
    var preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
