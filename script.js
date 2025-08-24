// script.js

// Tunggu halaman siap
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const fileInput = document.querySelector('input[type="file"]');

    // Buat elemen preview
    const preview = document.createElement('img');
    preview.style.maxWidth = '150px';
    preview.style.display = 'block';
    preview.style.marginTop = '10px';
    fileInput.parentNode.insertBefore(preview, fileInput.nextSibling);

    // Preview foto saat dipilih
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if(file) {
            if(file.size > 2 * 1024 * 1024){ // maksimal 2MB
                alert('Ukuran foto maksimal 2MB');
                this.value = ''; // reset input
                preview.src = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
        }
    });

    // Konfirmasi sebelum submit
    form.addEventListener('submit', function(e){
        const nama = form.querySelector('input[name="nama"]').value.trim();
        if(nama === ''){
            alert('Nama wajib diisi!');
            e.preventDefault();
        } else if(fileInput.files.length === 0){
            alert('Foto wajib diupload!');
            e.preventDefault();
        }
    });
});
