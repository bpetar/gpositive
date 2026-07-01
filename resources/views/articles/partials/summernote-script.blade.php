<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.2/summernote.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#technig').summernote({
            height: 300,
            callbacks: {
                onImageUpload: function(files) {
                    sendFile(files[0]);
                }
            }
        });

        function sendFile(file) {
            var data = new FormData();
            data.append('file', file);
            $.ajax({
                url: '{{ route('upload.image') }}',
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                type: 'POST',
                success: function(url) {
                    $('#technig').summernote('insertImage', url);
                },
                error: function() {
                    alert('Greška pri uploadu slike.');
                }
            });
        }
    });
</script>
