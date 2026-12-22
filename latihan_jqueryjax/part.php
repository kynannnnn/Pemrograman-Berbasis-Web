<body>
    <h1>JQuery AJAX</h1>
    <div>
        <button id="tombol">Ambil</button><hr/>

      <div id="hasil"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $("#tombol").on("click", function() {

      $.ajax({
        url: "part.php",
        success: function (data) {
          $("#hasil").html(data);
        },
      });
        });
    </script>
</body>
