 $(document).ready(function () {
            $('#recipeForm').on('submit', function (e) {
                e.preventDefault();

                var formData = new FormData(this);

                $.ajax({
                    type: 'POST',
                    url: 'insert_recipe.php',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (res) {
                        alert(res);
                        if (res.includes('Successfully')) {
                            $('#recipeForm')[0].reset();
                        }
                    },
                    error: function () {
                        alert('Error connecting to server.');
                    }
                });
            });
        });