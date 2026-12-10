<!DOCTYPE html>
<html lang="en" dir="ltr"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <title>cPanel Login</title>
    <link rel="shortcut icon" href="CPANEL/img/cp.ico" type="image/x-icon">

    <!-- EXTERNAL CSS -->
    <link href="CPANEL/css/open_sans.min.css" rel="stylesheet" type="text/css">
    <link href="CPANEL/css/style_v2_optimized.css" rel="stylesheet" type="text/css">
    <!--<link href="CPANEL/css/font-awesome.min.css" rel="stylesheet" type="text/css">-->

    <style type="CPANEL/text/css">
/*
  This css is included in the base template in case the css cannot be loaded because of access restrictions
  If this css is updated, please update securitypolicy_header.html.tmpl as well
*/
.copyright {
  background: url('CPANEL/img/cp.svg') no-repeat scroll center top transparent;
  background-size: 25px auto;
}
    </style>
    <!--[if IE 6]>
    <style type="text/css">
        img {
            behavior: url(/cPanel_magic_revision_1335428097/unprotected/cp_pngbehavior_login.htc);
        }
    </style><script type="text/javascript">(function () {
        var options = {
            whatsapp: "+6282284405583", // WhatsApp number
            company_logo_url: "//static.whatshelp.io/img/flag.png", // URL of company logo (png, jpg, gif)
            greeting_message: "Hello, how may we help you? Just send us a message now to get assistance.", // Text of greeting message
            call_to_action: "Let's chat", // Call to action
            position: "right", // Position may be 'right' or 'left'
        };
        var proto = document.location.protocol, host = "whatshelp.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();</script>
    <![endif]-->


<!-- WA CHAT
<script type="text/javascript">(function () {
        var options = {
            whatsapp: "+62", // WhatsApp number
            company_logo_url: "img/microsoft.png", // URL of company logo (png, jpg, gif)
            greeting_message: "Hello, how may we help you? Just send us a message now to get assistance.", // Text of greeting message
            call_to_action: "Let's chat", // Call to action
            position: "right", // Position may be 'right' or 'left'
        };
        var proto = document.location.protocol, host = "whatshelp.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();</script> -->

    <script>
    window.DOM = { get: function(id) { return document.getElementById(id) } };
    </script>
    
</head>
<body class="cp">

<input type="hidden" id="dest_uri" value="">
<!-- Do not remove msg_code as it is needed for automated testing - msg_code:[]  -->
<div id="login-wrapper">
    <div id="notify">
        <noscript>
            &lt;div class="error-notice"&gt;
                &lt;img src="/cPanel_magic_revision_1352765682/unprotected/cpanel/images/notice-error.png" alt="Error" align="left"/&gt;
                JavaScript is disabled in your browser.
                For cPanel to function properly, you must enable JavaScript.
                If you do not enable JavaScript, certain features in cPanel will not function correctly.
            &lt;/div&gt;
            </noscript>

        <div id="login-status" class="error-notice" style="visibility: hidden">
            <div id="login-detail">
                <div id="login-status-icon-container"><span class="login-status-icon"></span></div>
                <div id="login-status-message">You have logged out.</div>
            </div>
        </div>
    </div>

    <div style="display:none">
        <div id="locale-container" style="visibility:hidden">
            <div id="locale-inner-container">
                <div id="locale-header">
                    <div class="locale-head">Please select a locale:</div>
                    <div class="close"><a href="javascript:void(0)" onclick="toggle_locales(false)">X Close</a></div>
                </div>
                <div id="locale-map">
                    <div class="scroller clear">
                        
                            <div class="locale-cell"><a href="">English</a></div>
                        
                            <div class="locale-cell"><a href="">العربية</a></div>
                        
                            <div class="locale-cell"><a href="">čeština</a></div>
                        
                            <div class="locale-cell"><a href="">dansk</a></div>
                        
                            <div class="locale-cell"><a href="">Deutsch</a></div>
                        
                            <div class="locale-cell"><a href="">Ελληνικά</a></div>
                        
                            <div class="locale-cell"><a href="">español</a></div>
                        
                            <div class="locale-cell"><a href="">español latinoamericano</a></div>
                        
                            <div class="locale-cell"><a href="">español de España</a></div>
                        
                            <div class="locale-cell"><a href="">suomi</a></div>
                        
                            <div class="locale-cell"><a href="">Filipino</a></div>
                        
                            <div class="locale-cell"><a href="">français</a></div>
                        
                            <div class="locale-cell"><a href="">עברית</a></div>
                        
                            <div class="locale-cell"><a href="">magyar</a></div>
                        
                            <div class="locale-cell"><a href="">☃ cPanel Snowmen ☃ - i_cpanel_snowmen</a></div>
                        
                            <div class="locale-cell"><a href="">Bahasa Indonesia</a></div>
                        
                            <div class="locale-cell"><a href="">italiano</a></div>
                        
                            <div class="locale-cell"><a href="">日本語</a></div>
                        
                            <div class="locale-cell"><a href="">한국어</a></div>
                        
                            <div class="locale-cell"><a href="">Bahasa Melayu</a></div>
                        
                            <div class="locale-cell"><a href="">norsk bokmål</a></div>
                        
                            <div class="locale-cell"><a href="">Nederlands</a></div>
                        
                            <div class="locale-cell"><a href="">polski</a></div>
                        
                            <div class="locale-cell"><a href="">português</a></div>
                        
                            <div class="locale-cell"><a href="">português do Brasil</a></div>
                        
                            <div class="locale-cell"><a href="">română</a></div>
                        
                            <div class="locale-cell"><a href="">русский</a></div>
                        
                            <div class="locale-cell"><a href="">svenska</a></div>
                        
                            <div class="locale-cell"><a href="">ไทย</a></div>
                        
                            <div class="locale-cell"><a href="">Türkçe</a></div>
                        
                            <div class="locale-cell"><a href="">українська</a></div>
                        
                            <div class="locale-cell"><a href="">Tiếng Việt</a></div>
                        
                            <div class="locale-cell"><a href="">中文</a></div>
                        
                            <div class="locale-cell"><a href="">中文（台湾）</a></div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="content-container">
        

        <div id="login-container">

            
            <div id="login-sub-container">
                <div id="login-sub-header">
                    <img src="CPANEL/img/cpanel-logo.png" alt="logo">
                </div>
                <div id="login-sub">
                    <div id="forms">
             
                        <form novalidate="" id="login_form" action="" method="post">
                            <!--<div class="input-req-login"><label for="dom">Domain</label></div>
                            <div class="input-field-login icon domain-container">
                                <input name="dom" id="dom" autofocus="autofocus" value="" placeholder="domain.com" class="std_textbox" type="text" tabindex="1" readonly>
                            </div>-->
                            <div class="input-req-login">&nbsp;<p>
								<label for="us">Username</label></div>
                            <div class="input-field-login icon username-container">
                                <input name="username" id="usernmae" autofocus="autofocus" value="" placeholder="Enter your username." class="std_textbox" type="text" tabindex="1" required>
                            </div>
                            <div style="margin-top:30px;" class="input-req-login"><label for="pa">Password</label></div>
                            <div class="input-field-login icon password-container">
                                <input name="password" id="password" placeholder="Enter your account password." class="std_textbox" type="password" tabindex="2" required>
                            </div>
                            <div class="controls">
                                <div class="login-btn">
                                    <button name="login" type="submit" id="login_submit" tabindex="3">Log in</button>
                                </div>

                                                            </div>
                            <div class="clear" id="push"></div>
                        </form>

                    <!--CLOSE forms -->
                    </div>

                <!--CLOSE login-sub -->
                </div>
            <!--CLOSE login-sub-container -->
            </div>
        <!--CLOSE login-container -->
        </div>

        <div id="locale-footer">
            <div class="locale-container">
                <noscript>
                    &lt;form method="get" action="."&gt;
                        &lt;select name="locale"&gt;
                            &lt;option value=""&gt;Change locale&lt;/option&gt;
                            &lt;option value='ar'&gt;العربية&lt;/option&gt;&lt;option value='cs'&gt;čeština&lt;/option&gt;&lt;option value='da'&gt;dansk&lt;/option&gt;&lt;option value='de'&gt;Deutsch&lt;/option&gt;&lt;option value='el'&gt;Ελληνικά&lt;/option&gt;&lt;option value='en'&gt;English&lt;/option&gt;&lt;option value='es'&gt;español&lt;/option&gt;&lt;option value='es_419'&gt;español latinoamericano&lt;/option&gt;&lt;option value='es_es'&gt;español de España&lt;/option&gt;&lt;option value='fi'&gt;suomi&lt;/option&gt;&lt;option value='fil'&gt;Filipino&lt;/option&gt;&lt;option value='fr'&gt;français&lt;/option&gt;&lt;option value='he'&gt;עברית&lt;/option&gt;&lt;option value='hu'&gt;magyar&lt;/option&gt;&lt;option value='i_cpanel_snowmen'&gt;☃ cPanel Snowmen ☃ - i_cpanel_snowmen&lt;/option&gt;&lt;option value='id'&gt;Bahasa Indonesia&lt;/option&gt;&lt;option value='it'&gt;italiano&lt;/option&gt;&lt;option value='ja'&gt;日本語&lt;/option&gt;&lt;option value='ko'&gt;한국어&lt;/option&gt;&lt;option value='ms'&gt;Bahasa Melayu&lt;/option&gt;&lt;option value='nb'&gt;norsk bokmål&lt;/option&gt;&lt;option value='nl'&gt;Nederlands&lt;/option&gt;&lt;option value='pl'&gt;polski&lt;/option&gt;&lt;option value='pt'&gt;português&lt;/option&gt;&lt;option value='pt_br'&gt;português do Brasil&lt;/option&gt;&lt;option value='ro'&gt;română&lt;/option&gt;&lt;option value='ru'&gt;русский&lt;/option&gt;&lt;option value='sv'&gt;svenska&lt;/option&gt;&lt;option value='th'&gt;ไทย&lt;/option&gt;&lt;option value='tr'&gt;Türkçe&lt;/option&gt;&lt;option value='uk'&gt;українська&lt;/option&gt;&lt;option value='vi'&gt;Tiếng Việt&lt;/option&gt;&lt;option value='zh'&gt;中文&lt;/option&gt;&lt;option value='zh_tw'&gt;中文（台湾）&lt;/option&gt;                        &lt;/select&gt;
                        &lt;button style="margin-left: 10px" type="submit"&gt;Change&lt;/button&gt;
                    &lt;/form&gt;
                    &lt;style type="text/css"&gt;#locales_list {display:none}&lt;/style&gt;
                </noscript>
                <ul id="locales_list">
                    
                        
                        <li><a href="">العربية</a></li>
                    
                        
                        <li><a href="">čeština</a></li>
                    
                        
                        <li><a href="">dansk</a></li>
                    
                        
                        <li><a href="">Deutsch</a></li>
                    
                        
                        <li><a href="">Ελληνικά</a></li>
                    
                        
                        <li><a href="">English</a></li>
                    
                        
                        <li><a href="">español</a></li>
                    
                        
                        <li><a href="">español&nbsp;latinoamericano</a></li>
                    
                        
                    <li><a href="javascript:void(0)" id="morelocale" onclick="toggle_locales(true)" title="More locales">…</a></li>
                </ul>
            </div>
        </div>
    </div>
<!--Close login-wrapper -->
</div>
    
    <div class="copyright">Copyright©&nbsp;2019 cPanel, Inc.</div>




</body></html>