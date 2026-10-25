<?php
include_once("templates/header.php");
include_once("templates/footer.php");


if (isset($_GET['id'])) {
    $postID = $_GET['id'];
    $currentPost;

    foreach ($posts as $post) {
        if ($post['id'] == $postID) {
            $currentPost = $post;
        }
    }
}
?>


<main id="post-container">
    <div class="content-container">
        <h1 id="main-title"> <?= $currentPost['title'] ?> </h1>
        <p id="post-description"> <?= $currentPost['description'] ?> </p>
        <div class="img-container">
            <img src="<?= $BASE_URL ?>/img/<?= $currentPost['img'] ?>" alt="<?= $currentPost['title'] ?>">
        </div>
        <p class="post-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Consectetur
            cumque ipsam laudantium magnam nostrum officiis reiciendis sapiente, sed sit voluptates!
            Delectus fugiat, illo impedit laudantium nemo nobis quos sint temporibus.
        </p>
        <p class="post-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Consectetur
            cumque ipsam laudantium magnam nostrum officiis reiciendis sapiente, sed sit voluptates!
            Delectus fugiat, illo impedit laudantium nemo nobis quos sint temporibus.
        </p>
        <p class="post-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Consectetur
            cumque ipsam laudantium magnam nostrum officiis reiciendis sapiente, sed sit voluptates!
            Delectus fugiat, illo impedit laudantium nemo nobis quos sint temporibus.
        </p>
    </div>
    <aside id="nav-container">
        <h3 id="tags-title">Tags</h3>
        <ul id="tag-list">
            <?php foreach ($currentPost['tags'] as $tag) : ?>
                <li><a href="#"> <?= $tag ?> </a></li>
            <?php endforeach; ?>
        </ul>
        <h3 id="categories-title">Categorias</h3>
        <ul id="categories-list">
            <?php foreach ($categories as $category) : ?>
                <li><a href="#"> <?= $category ?> </a></li>
            <?php endforeach; ?>
        </ul>
    </aside>
</main>

