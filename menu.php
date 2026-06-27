<?php include('nav2.php'); ?>


<?php
session_start();

if(isset($_POST['add_cart']))
{
    $_SESSION['cart'][] = [
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'quantity' => 1
    ];
}
?>

<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="">

  <title> Feane </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />

</head>

<body class="sub_page">

  <div class="hero_area">
    <div class="bg-box">
      <img src="tamplate/images/hero-bg.jpg" alt="">
    </div>
 

<section class="food_section layout_padding-bottom">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Our Menu
        </h2>
      </div>

      <ul class="filters_menu">
        <li class="active" data-filter="*">All</li>
        <li data-filter=".burger">Burger</li>
        <li data-filter=".pizza">Pizza</li>
        <li data-filter=".pasta">Pasta</li>
        <li data-filter=".fries">Fries</li>
      </ul>

      <div class="filters-content">
        <div class="row grid">
          <div class="col-sm-6 col-lg-4 all pizza">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f1.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Delicious Pizza
                  </h5>
                  <p>
                    Loaded with melted mozzarella, fresh basil, and a tangy tomato sauce on a crispy hand-tossed crust.
                  </p>
                  <div class="options">
                    <h6>
                      $22
                    </h6>
      <a href="cart.php?item_name=Delicious Pizza&price=22" 
   class="btn btn-warning w-50 text-center">
    Add to Cart
</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all burger">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f2.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Delicious Burger
                  </h5>
                  <p>
                    A juicy grilled beef patty topped with cheddar cheese, lettuce, and our signature sauce in a soft bun.
                  </p>
                  <div class="options">
                    <h6>
                      $16
                    </h6>
            <a href="cart.php?item_name=Delicious Burger&price=16" class="btn btn-warning w-50 text-center">Add to Cart</a>
                                      </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all pizza">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f3.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Delicious Pizza
                  </h5>
                  <p>
                    A spicy pepperoni and jalapeno blend with extra cheese, baked fresh in a wood-fired oven.
                  </p>
                  <div class="options">
                    <h6>
                      $19
                    </h6>
            <a href="cart.php?item_name=Delicious Pizza&price=19"class="btn btn-warning w-50 text-center">Add to Cart</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all pasta">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f4.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Delicious Pasta
                  </h5>
                  <p>
                    Creamy alfredo pasta tossed with garlic, parmesan, and a hint of black pepper for a rich finish.
                  </p>
                  <div class="options">
                    <h6>
                      $20
                    </h6>
              
                    <a href="cart.php?item_name=Delicious Pasta&price=20"class="btn btn-warning w-50 text-center">Add to Cart</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all fries">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f5.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    French Fries
                  </h5>
                  <p>
                    Crispy golden fries seasoned with sea salt, served hot with your choice of dipping sauce.
                  </p>
                  <div class="options">
                    <h6>
                      $8
                    </h6>
            <a href="cart.php?item_name=French Fries&price=8"class="btn btn-warning w-50 text-center">Add to Cart</a></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all pizza">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f6.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Delicious Pizza
                  </h5>
                  <p>
                    A classic margherita pizza with fresh mozzarella, ripe tomatoes, and a drizzle of olive oil.
                  </p>
                  <div class="options">
                    <h6>
                      $17
                    </h6>
           <a href="cart.php?item_name=Delicious Pizza&price=17"class="btn btn-warning w-50 text-center">Add to Cart</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all burger">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f7.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Tasty Burger
                  </h5>
                  <p>
                    Double-stacked beef patties with crispy bacon, caramelized onions, and smoky BBQ sauce.
                  </p>
                  <div class="options">
                    <h6>
                      $18
                    </h6>
           <a href="cart.php?item_name=Tasty Burger&price=18"class="btn btn-warning w-50 text-center">Add to Cart</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all burger">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f8.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Tasty Burger
                  </h5>
                  <p>
                    A flame-grilled chicken patty with fresh greens, tomato, and a zesty mayo spread.
                  </p>
                  <div class="options">
                    <h6>
                      $14
                    </h6>
            <a href="cart.php?item_name=Tasty Burger&price=14"class="btn btn-warning w-50 text-center">Add to Cart</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-lg-4 all pasta">
            <div class="box">
              <div>
                <div class="img-box">
                  <img src="tamplate/images/f9.png" alt="">
                </div>
                <div class="detail-box">
                  <h5>
                    Delicious Pasta
                  </h5>
                  <p>
                    A hearty penne arrabbiata with a spicy tomato sauce, garlic, and fresh chili flakes.
                  </p>
                 <div class="options">
    <h6>$13</h6>

    
     <a href="cart.php?item_name=Delicious Pasta&price=13"class="btn btn-warning w-50 text-center">Add to Cart</a>

</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="btn-box">
        <a href="">
          View More
        </a>
      </div>
    </div>
  </section>
  


</body>

</html>


<?php include('footer.php'); ?>