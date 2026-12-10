
<!DOCTYPE html>
<html lang="en" data-theme=""><head>
    <title> Jane Doe </title>

    
    <meta charset="utf-8"><meta name="generator" content="Hugo 0.78.2" />
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="description" content="Call me Jane">
    
    <link rel="stylesheet"
          href="css/style.min.css"
          type="text/css">
    <link rel="stylesheet" href="css/custom.css" type="text/css">



<link rel="stylesheet" type="text/css" href="DataTables/css/jquery.dataTables.min.css"/>
 
<script type="text/javascript" src="DataTables/js/jquery-3.5.1.js"></script>
<script type="text/javascript" src="DataTables/js/jquery.dataTables.min.js"></script>

    <!--DT
    <script type="text/javascript" src="DataTables/1.10.20/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="DataTables/jquery-3.5.1.js"></script>

    <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
 
    <script type="text/javascript" src="DataTables/datatables.min.js"></script> -->
          <!--<link rel="stylesheet" 
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" 
    integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA==" 
    crossorigin="anonymous" />-->

    <script type="text/javascript" src="js/anatole-header.min.js">
        
    </script>
    
    <link rel="shortcut icon" href="http://y-z.my.id/dev/anatole/logo.png" type="image/x-icon">
    <!--<link rel="apple-touch-icon" sizes="180x180" href="https://themes.gohugo.io/theme/anatole/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://themes.gohugo.io/theme/anatole/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="https://themes.gohugo.io/theme/anatole/favicons/favicon-16x16.png">

    <link rel="canonical" href="https://themes.gohugo.io//theme/anatole/">

    
    <link rel="alternate" type="application/rss+xml" href="https://themes.gohugo.io//theme/anatole/index.xml" title="Website of Jane Doe" />
    
    
    
    <script type="text/javascript"
            src="https://themes.gohugo.io/theme/anatole/js/anatole-header.min.e782db136ec18d105a4552702eac49f4620d6867da3fbf808bd53e806c96be6e.js"
            integrity="sha256-54LbE27BjRBaRVJwLqxJ9GINaGfaP7&#43;Ai9U&#43;gGyWvm4="
            crossorigin="anonymous"></script>
    <meta name="twitter:card" content="summary_large_image"/>
<meta name="twitter:image" content="https://themes.gohugo.io/theme/anatole/images/site-feature-image.png"/>

<meta name="twitter:title" content=""/>
<meta name="twitter:description" content="Call me Jane"/>-->

</head>
<body>
	<div class="sidebar animated fadeInDown">
    <div class="logo-title">
    	<?php include 'part/logo.php'; ?>
    </div>
    <ul class="social-links">social-links:
        
            <li>
                <a href="https://de.linkedin.com/" rel="me" aria-label="Linkedin">
                    <i class="fab fa-linkedin fa-2x" aria-hidden="true">Link 1</i>
                </a>
            </li>
        
            <li>
                <a href="https://github.com/lxndrblz/anatole/" rel="me" aria-label="GitHub">
                    <i class="fab fa-github fa-2x" aria-hidden="true">Link 2</i>
                </a>
            </li>
        
            <li>
                <a href="https://www.instagram.com/" rel="me" aria-label="instagram">
                    <i class="fab fa-instagram fa-2x" aria-hidden="true">Link 3</i>
                </a>
            </li>
        
            <li>
                <a href="mailto:mail@alexbilz.com" rel="me" aria-label="e-mail">
                    <i class="fas fa-envelope fa-2x" aria-hidden="true">Link 4</i>
                </a>
            </li>
        
    </ul>
    <div class="footer">
        <div class="by_farbox">&copy; yz 2020 </div>
    </div>
</div>
<div class="main">
    <div class="page-top animated fadeInDown">
    <a role="button" class="navbar-burger" data-target="navMenu" aria-label="menu" aria-expanded="false">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
    </a>
    <ul class="nav" id="navMenu">
       <?php include 'part/nav.php'; ?> 
    </ul>
</div>

    <div class="autopagerize_page_element">
        <div class="content">
    <?php include 'content.php'; ?>
   

        </div>
    </div>
</div>
<!--
<script type="text/javascript"
        src="https://themes.gohugo.io/theme/anatole/js/jquery.min.86b1e8f819ee2d9099a783e50b49dff24282545fc40773861f9126b921532e4c.js"
        integrity="sha256-hrHo&#43;BnuLZCZp4PlC0nf8kKCVF/EB3OGH5EmuSFTLkw="
        crossorigin="anonymous"></script>




<script type="text/javascript"
        src="https://themes.gohugo.io/theme/anatole/js/bundle.min.0f9c74cb78f13d1f15f33daff4037c70354f98acfbb97a6f61708966675c3cae.js"
        integrity="sha256-D5x0y3jxPR8V8z2v9AN8cDVPmKz7uXpvYXCJZmdcPK4="
        crossorigin="anonymous"></script>

<script type="text/javascript"
        src="https://themes.gohugo.io/theme/anatole/js/medium-zoom.min.92f21c856129f84aeb719459b3e6ac621a3032fd7b180a18c04e1d12083f8aba.js"
        integrity="sha256-kvIchWEp&#43;ErrcZRZs&#43;asYhowMv17GAoYwE4dEgg/iro="
        crossorigin="anonymous"></script>
    -->
    <script type="text/javascript">
          $(document).ready(function() {
    $('#example').DataTable( {
        "scrollX": true,
        scrollCollapse: true,
        "pagingType": "full_numbers"
    } );
} );
</script>
</body>

</html>
