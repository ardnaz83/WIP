<div class="col-12 mx-auto tm-login-col">
                <div class="bg-white tm-block">
                    <div class="row">
                        <div class="col-12 text-center">
                            <!--<i class="fas fa-3x fa-tachometer-alt tm-site-icon text-center"></i>-->
                            <img src="img/logo.png" width="150">
                            <h5 class="tm-block-title mt-3">Guest Response Form</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <form action="mod/guest_response/process.php?act=add_response" method="post" class="tm-login-form">
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Name</label>
                                    <input class="form-control" name="id_res" type="hidden" placeholder="id" value="br" autofocus required>
                                    <input name="guest_name" type="text" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Your name" required autocomplete="">
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-5 col-form-label">Check-in Date</label>
                                    <input name="checkin_date" type="date" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Date of check-in" required>
                                </div></br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-form-label">Room Number</label>
                                    <input name="room_number" type="number" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Your room number" required >
                                </div><br>
                                <div class="input-group">
                                    <label class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-form-label">Responses</label>
                                    <textarea name="guest_response" class="form-control validate col-xl-9 col-lg-8 col-md-8 col-sm-7" placeholder="Please leave your responses" required ></textarea>
                                </div>
                                <div class="input-group mt-3">
                                    <button type="submit" class="btn btn-primary d-inline-block mx-auto">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>