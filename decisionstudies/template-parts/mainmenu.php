<nav class="mainnav">

  <ul class="mainmenu">

    <li class="mainmenu-element mainmenu-element--decision">

    <?php  if ( is_home() || is_front_page() ):?>

      <a href="#decision">

    <?php else: ?>

      <a href="<?php echo esc_url(home_url('/#decision')); ?>">

    <?php endif; ?>
        
        <p class="jp">決断学とは</p>
        <p class="en">Decision Studies</p>
      
      </a>

    </li>

    <li class="mainmenu-element mainmenu-element--concepts">

      <?php  if ( is_home() || is_front_page() ):?>

      <a href="#concepts">

      <?php else: ?>

        <a href="<?php echo esc_url(home_url('/#concepts')); ?>">

      <?php endif; ?>
        
        <p class="jp">基本概念</p>
        <p class="en">Concepts</p>
      
      </a>

    </li>

    <li class="mainmenu-element mainmenu-element--articles">

      <a href="<?php echo esc_url(home_url('/articles/')); ?>">

        <p class="jp">記事・コラム</p>
        <p class="en">Articles</p>
      
      </a>

    </li>

    <li class="mainmenu-element mainmenu-element--books">

      <?php  if ( is_home() || is_front_page() ):?>

        <a href="#books">

      <?php else: ?>

        <a href="<?php echo esc_url(home_url('/#books')); ?>">

      <?php endif; ?>
        
        <p class="jp">決断の正体</p>
        <p class="en">Books</p>
      
      </a>

    </li>

    <li class="mainmenu-element mainmenu-element--profile">

      <?php  if ( is_home() || is_front_page() ):?>

      <a href="#profile">

      <?php else: ?>

        <a href="<?php echo esc_url(home_url('/#profile')); ?>">

      <?php endif; ?>
        
        <p class="jp">提唱者</p>
        <p class="en">About</p>
      
      </a>

    </li>

    <li class="mainmenu-element mainmenu-element--contact">

      <a href="<?php echo esc_url(home_url('/contact/')); ?>">
        
        <p class="jp">コンタクト</p>
        <p class="en">Contact</p>
      
      </a>

    </li>

  </ul>

</nav>