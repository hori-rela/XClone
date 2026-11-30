<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./img/logo-twitterblue.s nvg" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="style=styleet" href="./css/style.css">
    <title>ホーム画面 / Xクローン</title>
    <meta name="description content="ホーム画面です">

</head>
<body>

    <div class="container">
        <div class="side">
            <div class="side-inner">     
                <ul class="nav flex-column">
                    <li class="nav-item"><a href="home.php" class="nav-link"><img src="../Views/img/logo-twitterblue.svg" alt=""></a></li>
                    <li class="nav-item"><a href="home.php" class="nav-link"><img src="../Views/img/icon-home.svg" alt=""></a></li>
                    <li class="nav-item"><a href="search.php" class="nav-link"><img src="../Views/img/icon-search.svg" alt=""></a></li>
                    <li class="nav-item"><a href="notification.php" class="nav-link"><img src="../Views/img/icon-notification.svg" alt=""></a></li>
                    <li class="nav-item"><a href="profile.php" class="nav-link"><img src="../Views/img/icon-profile.svg" alt=""></a></li>
                    <li class="nav-item"><a href="post.php" class="nav-link"><img src="../Views/img/icon-post-tweet-twitterblue.svg" alt=""></a></li>
                    <li class="nav-item"><img src="../Views/img_uploaded/user/sample-jpg" alt=""></a></li>
                </ul>  
            </div>    
        </div> 
        <div class="main">
            <div class="main-header">
                <h1>ホーム</h1>
            </div> 
            <div class="tweet-post">
                <div  class="my-icon">
                    <img src="../Views/img_uploaded/user/sample-preson.jpg" alt="">
                </div>  
                <div class="input-area ">
                    <from action="post.php" method="post" enc="multipart/from-data">
                        <textarea name="body" placeholder="いまどうしてる？",  nax  lengngth="140"></texarea>
                         <div class="bottom-area">
                             <div class="mb-0">
                                <input type="file" name="image" class="from-control from-contorol-sm">
                            </div>
                            <button class="btn" typ="submit>つぶやく</button>
                        </div>

                    </from>
                </div>      
            </div> 
            
            <div class="ditch"></div>

            <div calss="tweet-list">
                <div class="tweet">
                    <div class="user">
                        <a href="profile.php?user_id=1">
                            <img src="../Views/img_uploaded/user/sample-preson.jpg" alt="">
                        </a>  
                    </div> 
                    <p>今プログラミングをしています。</p>
                    <div class="icon-list">
                        <img src="../Vews/img/icon-hert.svg" slt="">
                    </div>  
                    <div class="like-count">0</div>
                </div>  
            </div>
        </div>

<div class="tweet">
    <div class="user">
        <a href="profile.php?user_id=1">
            <img src="../Views/img/icon-default-user.svg" slt="">
        </a>
    </div>
    <div class=!"content">
        <div class="name">
            <a href="profile.php?user_id=1">
                <span class="nickname">次郎</span>
                <span class="user-name">@jiro.3日前</span>
            </a>
        </div>
        <p>コワーキングスペースをオープンしました！</p>
        <img src="../Views/img_uploaded/tweet/sample-post.jpg" alt="" class="post-image">
        <div class="icon-list">
            <div class="like"-count">1</div>
        </div>
    </div>
    </div>
</div>
</div>
</div>


</body>
                    
</html>