<nav class="w3-sidebar w3-bar-block w3-collapse w3-animate-left w3-card" style="z-index:3;width:250px;" id="mySidebar">
  <a class="w3-bar-item w3-button w3-border-bottom w3-large" href="index.php  "><img src="http://smallserver.online/v1/images/logo.png" style="width:20%; height: 20%;"> Small Server</a>
  <a class="w3-bar-item w3-button w3-hide-large w3-large" href="javascript:void(0)" onclick="w3_close()">Close <i class="fa fa-remove"></i></a>
  <a class="w3-bar-item w3-button " href="index.php">Home</a>
  <a class="w3-bar-item w3-button" href="?p=container">Container</a>
  <a class="w3-bar-item w3-button" href="?p=form">Form</a>
  <a class="w3-bar-item w3-button" href="logout.php">Logout</a>
  <div>
    <a class="w3-bar-item w3-button" w3-light onclick="myAccordion('table')" href="javascript:void(0)">Table <i class="fa fa-caret-down"></i></a>
    <div id="table" class="w3-hide">
      <a class="w3-bar-item w3-button" href="?p=table&basic">Basic</a>
      <a class="w3-bar-item w3-button" href="?p=table&datatable">Data table</a>
      <a class="w3-bar-item w3-button" href="#">Link3</a>
    </div>
  </div>
  <div>
    <a class="w3-bar-item w3-button" onclick="myAccordion('d2')" href="javascript:void(0)">Dropdown 2 <i class="fa fa-caret-down"></i></a>
    <div id="d2" class="w3-hide">
      <a class="w3-bar-item w3-button" href="#">Link1</a>
      <a class="w3-bar-item w3-button" href="#">Link2</a>
      <a class="w3-bar-item w3-button" href="#">Link3</a>
    </div>
  </div>
</nav>