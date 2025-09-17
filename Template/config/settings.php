<?php
?>
<head>
    <link rel="stylesheet" href="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/css/style.css">
    <script src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/js/jquery.min.js"></script>
    <script src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/js/aioa-setting.js"></script>
    <script src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/js/sweetalert2.min.js"></script>
    <style>
        body{
            font-family: "Roboto", sans-serif;
        }
        h1{
            font-family: "Rubik", sans-serif;
        }
        .aioa-cancel-button {
            text-decoration: none;
            display: inline-block;
            vertical-align: middle;
            border: 2px solid #420083;
            border-radius: 4px;
            background-color: #420083;
            box-shadow: 0px 0px 2px 0px #333333;
            color: #ffffff;
            text-align: center;
            box-sizing: border-box;
            padding: 10px;
        }
        .aioa-cancel-button:hover {
            border-color: #420083;
            background-color: white;
            box-shadow: 0px 0px 2px 0px #333333;
            color:black;
        }
        .aioa-cancel-button:hover .mb-text {
            color: #420083;
        }
        .aioa-settings-panel .icon input[type=radio] +label{
            width: 130px;
            height: 130px;
            padding: 10px !important;
            text-align: center;
            background-color: #f7f9ff;
            outline: 4px solid #f7f9ff;
            outline-offset: -4px;
            border-radius: 10px;
            background: #420083;
        }
        .header-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .header-content img {
            max-width: 510px; /* Adjust image size */
            height: auto;
        }
        /* Rest of your styles */
        .all-in-one-accessibility-wrap .accessibility-settings .all-one-accessibility-form .icon-size-wrapper .option, .all-in-one-accessibility-wrap .accessibility-settings .all-one-accessibility-form .icon-type-wrapper .option {
            width: 130px;
            height: 130px;
            padding: 10px !important;
            text-align: center;
            background-color: #420083;
            outline: 4px solid #fff;
            outline-offset: -4px;
            border-radius: 10px;
        }
        .all-in-one-accessibility-wrap .accessibility-settings .all-one-accessibility-form {
            margin: 0 auto 40px;
            border-radius: 19px;
            background: #e9efff;
            padding: 48px 22px 13px 98px;
        }
    </style>
</head>
<div class="panel panel-default aioa-settings-panel">
    <div class="panel-body">
        <input type="hidden" id="username" name="username" value="" />
        <input type="hidden" id="email" name="email" value="" />
        <div class="shopify-wrap-block">
            <div class="container">
                <div class="set-width">
                    <div class="all-in-one-accessibility-wrap">
                        <div class="accessibility-settings">
                            <div class="all-one-accessibility-form">
                                <div class="all-one-accessibility-form-inner">
                                    <form id="widget-form" name="widget-form" class="form-controler">
                                        <div class="mb-3 row">
                                            <div class="col-sm-12">
                                                <div class="header-content">
                                                    <h1 class="mb-0 text-black">
                                                        <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/all-in-one-accessibility-logo.svg"
                                                             alt="All in One Accessibility - Skynet Technologies">
                                                    </h1>
                                                </div>
                                                <div class="form-text">
                                                    <B>NOTE: Currently, All in One Accessibility is dedicated to enhancing accessibility
                                                        specifically for websites and online stores.</B>
                                                    <B>  <p>Please <a href="https://ada.skynettechnologies.us/trial-subscription" target="_blank">Upgrade</a>
                                                            to full
                                                            version of All in One Accessibility Pro with 10 days free trial</p></B>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3 row d-none" id="license_key_html">
                                            <label for="inputPassword" class="col-sm-3 col-form-label">License Key required for full
                                                version:</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="license_key" class="form-control" id="license_key" value=""
                                                       onkeyup="mylicensekey()" />

                                                <p class="form-text " id="error_message">Please enter valid License Key</p>
                                            </div><br>
                                        </div>
                                        <div class="mb-3 row " id="colorcode_html">
                                            <h3 class="col-sm-3 col-form-label">Hex color code:</h3>
                                            <div class="col-sm-9">
                                                <input type="text" name="colorcode"  style="height:auto" class="form-control" id="colorcode" value="" />
                                                <div class="form-text">You can customize the ADA Widget color. For example: FF5733</div>
                                            </div>
                                        </div>
                                        <div class="icon-custom-position-wrapper mb-3 row">
                                            <div class="col-sm-12 mb-4">
                                                <label class="custom-switcher ">
                                                      <span class="custom-switcher_right">
                                                        <input type="checkbox" id="custom-position-switcher" class="custom-switcher_inp_2"
                                                               value="1" />
                                                        <span class="custom-switcher_body" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                              title="Toggle to override <Top Left> position" data-bs-custom-class="switcher-tooltip">
                                                        </span>
                                                        <span class="custom-switcher_label">Enable precise accessibility widget icon position:</span>
                                                      </span>
                                                </label>
                                                <div class="custom-position-controls hide">
                                                    <div class="row">
                                                        <div class="col-auto">
                                                            <div class="input-group mb-3">
                                                                <input type="number"  style="height:auto;border-bottom-right-radius: 0px;
    border-top-right-radius: 0px;"  min="0" max="250" class="form-control" id="custom_position_x_value"
                                                                       aria-label="Value in pixels" aria-describedby="pos-value-input_1" oninput="this.value = Math.min(Math.max(this.value, 0), 250)" />
                                                                <span class="input-group-text"  style="height:auto"  id="pos-value-input_1">PX</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <select class="form-select"  style="height:auto" name="custom_position_x_direction" aria-label="Default select example">
                                                                <option selected value="cust-pos-to-the-right">To the right</option>
                                                                <option value="cust-pos-to-the-left">To the left</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-auto">
                                                            <div class="input-group mb-3">
                                                                <input type="number"  style="height:auto;border-bottom-right-radius: 0px;
    border-top-right-radius: 0px;"  min="0" max="250" class="form-control" id="custom_position_y_value"
                                                                       aria-label="Value in pixels" aria-describedby="pos-value-input_2" oninput="this.value = Math.min(Math.max(this.value, 0), 250)"/>
                                                                <span class="input-group-text"  style="height:auto"  id="pos-value-input_2">PX</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <select class="form-select"  style="height:auto" name="custom_position_y_direction" aria-label="Default select example">
                                                                <option selected value="cust-pos-to-the-lower">To the bottom</option>
                                                                <option value="cust-pos-to-the-upper">To the top</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="description">0 - 250px are permitted values</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3 row widget-position" id="position_html">
                                            <label class="fcol-sm-3 col-form-label">Where would you like to place the accessibility icon on your
                                                site?
                                            </label>
                                            <div class="col-sm-12 three-col">
                                                <div
                                                        class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-top-left" name="position" value="top_left"
                                                           class="form-radio" />

                                                    <label for="edit-position-top-left" class="option">Top left</label>
                                                </div>
                                                <div class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-top-center" name="position" value="top_center" class="form-radio" />
                                                    <label for="edit-position-top-center" class="option">Top Center</label>
                                                </div>
                                                <div class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-top-right" name="position" value="top_right"
                                                           class="form-radio" />
                                                    <label for="edit-position-top-right" class="option">Top Right</label>
                                                </div>
                                                <div
                                                        class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-middel-left" name="position" value="middel_left"
                                                           class="form-radio" />

                                                    <label for="edit-position-middel-left" class="option">Middle left</label>
                                                </div>
                                                <div
                                                        class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-middel-right" name="position" value="middel_right"
                                                           class="form-radio" />

                                                    <label for="edit-position-middel-right" class="option">Middle Right</label>
                                                </div>
                                                <div
                                                        class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-bottom-left" name="position" value="bottom_left"
                                                           class="form-radio" />

                                                    <label for="edit-position-bottom-left" class="option">Bottom left</label>
                                                </div>
                                                <div
                                                        class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-bottom-center" name="position" value="bottom_center"
                                                           class="form-radio" />

                                                    <label for="edit-position-bottom-center" class="option">Bottom Center</label>
                                                </div>
                                                <div
                                                        class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                    <input type="radio" id="edit-position-bottom-right" checked="" name="position"
                                                           value="bottom_right" class="form-radio" />

                                                    <label for="edit-position-bottom-right" class="option">Bottom Right</label>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- widget icon size -->

                                        <h3>Select Widget Size:</h3>
                                        <div class="form-radios  mb-3">
                                            <div class="form-radio-item">
                                                <input data-drupal-selector="edit-widget-size-regularsize" aria-describedby="edit-widget-size--description"  type="radio" id="edit-widget-size-regularsize" name="widget_size" value="0" checked="checked" class="form-radio form-boolean form-boolean--type-radio" wfd-id="id15">
                                                <label for="edit-widget-size-regularsize" class="form-item__label option">Regular Size</label>
                                            </div>
                                            <div class="form-radio-item">
                                                <input data-drupal-selector="edit-widget-size-oversize" aria-describedby="edit-widget-size--description" type="radio" id="edit-widget-size-oversize" name="widget_size" value="1" class="form-radio form-boolean form-boolean--type-radio" wfd-id="id16">
                                                <label for="edit-widget-size-oversize" class="form-item__label option">Oversize</label>
                                            </div>
                                            <div style="font-size: small;" id="edit-widget-size--wrapper--description" data-drupal-field-elements="description" class="fieldset__description">It only works on desktop view.</div>
                                        </div>

                                        <div class="icon-type-wrapper row " id="select_icon_type">
                                            <label class="fcol-sm-12 col-form-label" style="margin-left: -10.500px; margin-right: -10.500px;">Select icon type:</label>
                                            <div class="col-sm-12" style=" margin-right: -15px;">
                                                <div class="row">
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-1" checked="" name="aioa_icon_type"
                                                                   value="aioa-icon-type-1" class="form-radio" />
                                                            <label for="edit-type-1" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="65" height="65" style="height: 65px;" />
                                                                <span class="visually-hidden">Type 1</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-2" name="aioa_icon_type" value="aioa-icon-type-2" class="form-radio" />
                                                            <label for="edit-type-2" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-2.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 2</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-3" name="aioa_icon_type" value="aioa-icon-type-3"
                                                                   class="form-radio" />
                                                            <label for="edit-type-3" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-3.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 3</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-4" name="aioa_icon_type" value="aioa-icon-type-4"
                                                                   class="form-radio" />
                                                            <label for="edit-type-4" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-4.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 4</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-5" name="aioa_icon_type" value="aioa-icon-type-5"
                                                                   class="form-radio" />
                                                            <label for="edit-type-5" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-5.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 5</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-6" name="aioa_icon_type" value="aioa-icon-type-6"
                                                                   class="form-radio" />
                                                            <label for="edit-type-6" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-6.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 6</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-7" name="aioa_icon_type" value="aioa-icon-type-7"
                                                                   class="form-radio" />
                                                            <label for="edit-type-7" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-7.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 7</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-8" name="aioa_icon_type" value="aioa-icon-type-8"
                                                                   class="form-radio" />
                                                            <label for="edit-type-8" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-8.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 8</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-9" name="aioa_icon_type" value="aioa-icon-type-9"
                                                                   class="form-radio" />
                                                            <label for="edit-type-9" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-9.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 9</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-10" name="aioa_icon_type" value="aioa-icon-type-10"
                                                                   class="form-radio" />
                                                            <label for="edit-type-10" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-10.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 10</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-11" name="aioa_icon_type" value="aioa-icon-type-11"
                                                                   class="form-radio" />
                                                            <label for="edit-type-11" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-11.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 11</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-12" name="aioa_icon_type" value="aioa-icon-type-12"
                                                                   class="form-radio" />
                                                            <label for="edit-type-12" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-12.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 12</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-13" name="aioa_icon_type" value="aioa-icon-type-13"
                                                                   class="form-radio" />
                                                            <label for="edit-type-13" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-13.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 13</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-14" name="aioa_icon_type" value="aioa-icon-type-14"
                                                                   class="form-radio" />
                                                            <label for="edit-type-14" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-14.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 14</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-15" name="aioa_icon_type" value="aioa-icon-type-15"
                                                                   class="form-radio" />
                                                            <label for="edit-type-15" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-15.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 15</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-16" name="aioa_icon_type" value="aioa-icon-type-16"
                                                                   class="form-radio" />
                                                            <label for="edit-type-16" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-16.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 16</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-17" name="aioa_icon_type" value="aioa-icon-type-17"
                                                                   class="form-radio" />
                                                            <label for="edit-type-17" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-17.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 17</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-18" name="aioa_icon_type" value="aioa-icon-type-18"
                                                                   class="form-radio" />
                                                            <label for="edit-type-18" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-18.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 18</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-19" name="aioa_icon_type" value="aioa-icon-type-19"
                                                                   class="form-radio" />
                                                            <label for="edit-type-19" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-19.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 19</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-20" name="aioa_icon_type" value="aioa-icon-type-20"
                                                                   class="form-radio" />
                                                            <label for="edit-type-20" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-20.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 20</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-21" name="aioa_icon_type" value="aioa-icon-type-21"
                                                                   class="form-radio" />
                                                            <label for="edit-type-21" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-21.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 21</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-22" name="aioa_icon_type" value="aioa-icon-type-22"
                                                                   class="form-radio" />
                                                            <label for="edit-type-22" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-22.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 22</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-23" name="aioa_icon_type" value="aioa-icon-type-23"
                                                                   class="form-radio" />
                                                            <label for="edit-type-23" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-23.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 23</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-24" name="aioa_icon_type" value="aioa-icon-type-24"
                                                                   class="form-radio" />
                                                            <label for="edit-type-24" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-24.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 24</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-25" name="aioa_icon_type" value="aioa-icon-type-25"
                                                                   class="form-radio" />
                                                            <label for="edit-type-25" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-25.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 25</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-26" name="aioa_icon_type" value="aioa-icon-type-26"
                                                                   class="form-radio" />
                                                            <label for="edit-type-26" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-26.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 26</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-27" name="aioa_icon_type" value="aioa-icon-type-27"
                                                                   class="form-radio" />
                                                            <label for="edit-type-27" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-27.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 27</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-28" name="aioa_icon_type" value="aioa-icon-type-28"
                                                                   class="form-radio" />
                                                            <label for="edit-type-28" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-28.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 28</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-type-29" name="aioa_icon_type" value="aioa-icon-type-29"
                                                                   class="form-radio" />
                                                            <label for="edit-type-29" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-29.svg"
                                                                     width="65" height="65" style="height: 65px;"/>
                                                                <span class="visually-hidden">Type 29</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="icon-custom-size-wrapper mb-3 row">
                                                <div class="col-sm-12">
                                                    <label class="custom-switcher ">
                          <span class="custom-switcher_right">
                            <input type="checkbox" id="custom-size-switcher" class="custom-switcher_inp_2" value="1" />
                            <span class="custom-switcher_body" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                  title="Toggle to override selected size" data-bs-custom-class="switcher-tooltip">
                            </span>
                            <span class="custom-switcher_label">Enable icon custom size:</span>
                          </span>
                                                    </label>
                                                    <div class="custom-size-controls hide">
                                                        <div class="row">

                                                        </div>
                                                        <div class="col-auto controls ms-0">
                                                            <label for="exact-icon-size" class="form-label">Select exact icon size:</label>
                                                            <div class="input-group mb-2">
                                                                <input type="number" class="form-control"  style="height:auto"  id="widget_icon_size_custom" name="widget_icon_size_custom"  aria-label="Value in pixels" aria-describedby="size-value-input_1" />
                                                                <span class="input-group-text"  style="height:auto"  id="size-value-input_1">PX</span>
                                                            </div>
                                                            <div class="description">20 - 150px are permitted values</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="icon-size-wrapper widget-icon row " id="select_icon_size">
                                            <label class="fcol-sm-12 col-form-label">Select icon size for Desktop: </label>

                                            <div class="col-sm-12" style="padding-right: calc(var(--bs-gutter-x)* .2);padding-left: calc(var(--bs-gutter-x)* .2);">
                                                <div class="row">
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-big" name="aioa_icon_size" value="aioa-big-icon"
                                                                   class="form-radio" />
                                                            <label for="edit-size-big" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="75" height="75" style="height: 75px;"  class="iconimg"/>
                                                                <span class="visually-hidden">Big</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-medium" checked="" name="aioa_icon_size"
                                                                   value="aioa-medium-icon" class="form-radio" />
                                                            <label for="edit-size-medium" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="65" height="65" style="height: 65px;"  class="iconimg"/>
                                                                <span class="visually-hidden">Medium</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-default" name="aioa_icon_size" value="aioa-default-icon"
                                                                   class="form-radio" />
                                                            <label for="edit-size-default" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="55" height="55" style="height: 55px;"  class="iconimg"/>
                                                                <span class="visually-hidden">Default</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-small" name="aioa_icon_size" value="aioa-small-icon"
                                                                   class="form-radio" />
                                                            <label for="edit-size-small" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="45" height="45" style="height: 45px;"  class="iconimg"/>
                                                                <span class="visually-hidden">Small</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-extra-small" name="aioa_icon_size"
                                                                   value="aioa-extra-small-icon" class="form-radio" />
                                                            <label for="edit-size-extra-small" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="35" height="35" style="height: 35px;"   class="iconimg"/>
                                                                <span class="visually-hidden">Extra Small</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="icon-size-wrapper row" style="display: none">
                                            <label class="fcol-sm-12 col-form-label">Select icon size for mobile: </label>
                                            <div class="col-sm-12">
                                                <div class="row">
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-big" name="aioa_icon_size_mb" value="aioa-big-icon-mb"
                                                                   class="form-radio" />
                                                            <label for="edit-size-big" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="75" height="75" />
                                                                <span class="visually-hidden">Big</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-medium" checked="" name="aioa_icon_size_mb"
                                                                   value="aioa-medium-icon-mb" class="form-radio" />
                                                            <label for="edit-size-medium" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="65" height="65" />
                                                                <span class="visually-hidden">Medium</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-default" name="aioa_icon_size_mb"
                                                                   value="aioa-default-icon-mb" class="form-radio" />
                                                            <label for="edit-size-default" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="55" height="55" />
                                                                <span class="visually-hidden">Default</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-small" name="aioa_icon_size_mb" value="aioa-small-icon-mb"
                                                                   class="form-radio" />
                                                            <label for="edit-size-small" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="45" height="45" />
                                                                <span class="visually-hidden">Small</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto mb-30">
                                                        <div
                                                                class="js-form-item form-item js-form-type-radio form-type-radio js-form-item-position form-item-position">
                                                            <input type="radio" id="edit-size-extra-small" name="aioa_icon_size_mb"
                                                                   value="aioa-extra-small-icon-mb" class="form-radio" />
                                                            <label for="edit-size-extra-small" class="option">
                                                                <img src="<?= $this->url->dir() ?>plugins/AllinOneAccessibility/Assets/images/aioa-icon-type-1.svg"
                                                                     width="35" height="35"  />
                                                                <span class="visually-hidden">Extra Small</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="save-changes-btn">
                                            <button type="submit" id="submit" class="btn btn-primary" style="padding: 2%;background-color: #420083;">Save Changes</button>
                                            <div class="mt-3 row " id="save-changes-success">
                                                <div class="col-sm-12">
                                                    <div class="form-text">It may take a few seconds for changes to appear on your website. If you
                                                        don't see the changes, try clearing your browser cache or checking in a private browsing window.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
<!--                                    <div id="loader">-->
<!--                                        <div class="spinner"></div>-->
<!--                                    </div>-->
                                    <div id="loader" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; justify-content:center; align-items:center;">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                    <input type="hidden" id="saved_icon_type" value="">
                                    <input type="hidden" id="saved_icon_size" value="">
                                    <input type="hidden" id="saved_icon_size_mb" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

