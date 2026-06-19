<!-- 

    Structure:
        - index.php
        - shop (folder)
            - index.php
        - location (folder)
            - index.php
        - contact (folder)
            - index.php
        - assets
            - code
                - html
                    - head.html
                    - header.html
                    - footer.html
                - style
                    - style.css
            - images
                - favicon
                    - logo.png
                - logo
                    - logo-name-vertical.png

-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require("../assets/code/html/head.html") ?>
        <title>location | greenleaf | The weed with Tegridy</title>
    </head>
    <body>
        <?php require("../assets/code/html/header.html") ?>

        <section class="main location">
            <div class="wide-img">
                <img src="http://localhost/greenleaf.com/assets/images/wide/location_wde.jpg" alt="" class="img-wide">
            </div>
        </section>

        <?php require("../assets/code/html/footer.html") ?>
    </body>
</html>