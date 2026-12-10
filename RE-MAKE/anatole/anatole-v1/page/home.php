<div class="post animated fadeInDown">
<?php
if (empty($_GET['p'])){
    ?>
    
        <div class="post-title">
                <h3><a href="">Lorem Ipsum</a>
                </h3>
            </div>
            <div class="post-content">
                <div class="p_part"><p><p>"Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit..."
"There is no one who loves pain itself, who seeks after it and wants to have it, simply because it is pain..."</p></p></div>
            </div>
            <div class="post-footer">
                <div class="meta">
                    <div class="info"><em class="fas fa-calendar-day"></em><span
                                class="date">Mon, Mar 11, 2019</span>
                        <a class="tag"
                                   href="https://themes.gohugo.io//theme/anatole/tags/markdown/">markdown</a><a class="tag"
                                   href="https://themes.gohugo.io//theme/anatole/tags/css/">css</a><a class="tag"
                                   href="https://themes.gohugo.io//theme/anatole/tags/html/">html</a>
                    </div>
                </div>
            </div>
    
    <?php
}

else {
    ?>
    <div class="page_404">

                <h1>404</h1>
                <h2>Page Not Found</h2>
                <p>Sorry, this page does not exist.</p><p>You can head back to <a href=index.php>homepage</a>.</p>
            </div>
            <?php

}

?>
</div>