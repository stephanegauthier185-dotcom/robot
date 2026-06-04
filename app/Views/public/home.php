<?php

use App\Helpers\Helper;

$uriSegments = Helper::getUriSegments();
?>
<main class="home-page" style="overflow: hidden;">

    <section class="info">
        <picture id="smart-trading-picture">
            <!-- <source media="(max-width: 768px)" srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading4600.png">
            <source media="(max-width: 1024px)" srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading1024.png">
            <source media="(max-width: 1440px)" srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading1440.jpg">
            <source media="(max-width: 1600px)" srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading1600.jpg">
            <source media="(max-width: 1920px)" srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading1920.jpg">
            <img srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading3200.jpg" alt="smart trading"> -->
            <source media="(max-width: 768px)" srcset="wp-content/themes/fxhelios/assets/img/home/smart_trading4600.png">
            <img src="wp-content/themes/fxhelios/assets/img/home/smart_trading3200.png">
        </picture>
        <div class="info-block _anim-items">
            <div class="info-text">
                <h1 class="info-title"><span class="info-color">Smarter</span><br>Trading</h1>
                <p class="info-subtitle">with zero spreads*</p>
                <span class="info-stroke"></span>
                <div class="info-btn">
                    <a href="<?=BASE_URL?>" class="register-btn" data-link="reg">Register<span class="btn_triangle"></span></a>
                    <br>
                    <span class="info-small"><a href="<?=BASE_URL?>" class="color-link">*check our account types</a></span>
                </div>
            </div>
        </div>
        <div class="info-panel">
            <div class="brand-row">
                <div class="brand-col _anim-items">
                    <span class="info-value">0%</span>This is an excellent trading account that caters to all types of traders, offering floating FX spreads starting from 1.8 pips and the ability to trade micro lots.


                    <span class="info-name">Funding fees</span>
                </div>
                <div class="brand-col _anim-items">
                    <span class="info-value">1:500</span>
                    <span class="info-name">Maximum Leverage</span>
                </div>
                <div class="brand-col _anim-items">
                    <span class="info-value">0.01</span>
                    <span class="info-name">Micro Lot Trading</span>
                </div>
                <div class="brand-col _anim-items">
                    <span class="info-value">2100+</span>
                    <span class="info-name">Instruments</span>
                </div>
                <div class="brand-col _anim-items">
                    <span class="info-value">&#60;13MS</span>
                    <span class="info-name">Ultra-fast Execution</span>
                </div>
            </div>
        </div>
    </section>


    <!-- start conditions -->
    <section class="conditions">
        <div class="container-main">
            <div class="brand-row">
                <div class="brand-col">
                    <div class="conditions-body">
                        <h2 class="conditions-title">Superior Conditions</h2>
                        <p class="conditions-subtitle"><span class="rz-VIP FX"></span>takes pride in providing the best possible trading experience for its clients, with a commitment to transparency and quality execution, alongside some of the best trading conditions in the industry.</p>
                        <ul class="conditions-lists">
                            <li class="conditions-list">
                                <div class="conditions-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                                        <path d="M13.3333 21.8673L8 16.534L9.86667 14.6673L13.3333 18.134L22.1333 9.33398L24 11.2007L13.3333 21.8673Z" fill="$fill-second" class="svg-fill--second"></path>
                                    </svg>
                                </div>
                                <p class="conditions-name">Ultra-low latency</p>
                            </li>
                            <li class="conditions-list">
                                <div class="conditions-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                                        <path d="M13.3333 21.8673L8 16.534L9.86667 14.6673L13.3333 18.134L22.1333 9.33398L24 11.2007L13.3333 21.8673Z" fill="$fill-second" class="svg-fill--second"></path>
                                    </svg>
                                </div>
                                <p class="conditions-name">No dealing desk intervention</p>
                            </li>
                            <li class="conditions-list">
                                <div class="conditions-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                                        <path d="M13.3333 21.8673L8 16.534L9.86667 14.6673L13.3333 18.134L22.1333 9.33398L24 11.2007L13.3333 21.8673Z" fill="$fill-second" class="svg-fill--second"></path>
                                    </svg>
                                </div>
                                <p class="conditions-name">Competitive spreads with no commission</p>
                            </li>
                            <li class="conditions-list">
                                <div class="conditions-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                                        <path d="M13.3333 21.8673L8 16.534L9.86667 14.6673L13.3333 18.134L22.1333 9.33398L24 11.2007L13.3333 21.8673Z" fill="$fill-second" class="svg-fill--second"></path>
                                    </svg>
                                </div>
                                <p class="conditions-name">Deep liquidity providing the best possible bid and ask prices</p>
                            </li>
                            <li class="conditions-list">
                                <div class="conditions-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                                        <path d="M13.3333 21.8673L8 16.534L9.86667 14.6673L13.3333 18.134L22.1333 9.33398L24 11.2007L13.3333 21.8673Z" fill="$fill-second" class="svg-fill--second"></path>
                                    </svg>
                                </div>
                                <p class="conditions-name">Ultra-fast execution with most orders filled in less than 13ms</p>
                            </li>
                        </ul>
                        <div class="conditions-more">
                            <p class="conditions-desc">*read more about our trading conditions <a href="<?=BASE_URL?>" class="color-link">here</a><br>or contact our <a href="<?=BASE_URL?>" class="color-link">support team</a></p>
                        </div>
                    </div>
                </div>
                <div class="brand-col">
                    <div class="conditions-body">
                        <!-- TradingView Widget BEGIN -->
                        <div class="tradingview-widget-container">
                            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
                                {
                                    "colorTheme": "dark",
                                    "dateRange": "12M",
                                    "showChart": false,
                                    "locale": "en",
                                    "largeChartUrl": "",
                                    "showSymbolLogo": true,
                                    "showFloatingTooltip": false,
                                    "isTransparent": true,
                                    "width": "100%",
                                    "height": "450",
                                    "tabs": [{
                                            "title": "Forex",
                                            "symbols": [{
                                                    "s": "FX:EURUSD",
                                                    "d": "EUR/USD"
                                                },
                                                {
                                                    "s": "FX:GBPUSD",
                                                    "d": "GBP/USD"
                                                },
                                                {
                                                    "s": "FX:USDJPY",
                                                    "d": "USD/JPY"
                                                },
                                                {
                                                    "s": "FX:USDCHF",
                                                    "d": "USD/CHF"
                                                },
                                                {
                                                    "s": "FX:AUDUSD",
                                                    "d": "AUD/USD"
                                                },
                                                {
                                                    "s": "FX:USDCAD",
                                                    "d": "USD/CAD"
                                                }
                                            ],
                                            "originalTitle": "Forex"
                                        },
                                        {
                                            "title": "Cryptocurrency",
                                            "symbols": [{
                                                    "s": "BINANCE:BTCUSDT"
                                                },
                                                {
                                                    "s": "BINANCE:ETHUSDT"
                                                },
                                                {
                                                    "s": "BINANCE:ADAUSDT"
                                                },
                                                {
                                                    "s": "BINANCE:BCHUSDT"
                                                },
                                                {
                                                    "s": "BINANCE:DOTUSDT"
                                                },
                                                {
                                                    "s": "BINANCE:SOLUSDT"
                                                }
                                            ]
                                        },
                                        {
                                            "title": "Shares",
                                            "symbols": [{
                                                    "s": "TVC:US10Y"
                                                },
                                                {
                                                    "s": "TVC:US01Y"
                                                },
                                                {
                                                    "s": "TVC:DE10Y"
                                                },
                                                {
                                                    "s": "TVC:US03MY"
                                                },
                                                {
                                                    "s": "LUXSE:USP9485MAA73"
                                                },
                                                {
                                                    "s": "TVC:JP10Y"
                                                },
                                                {
                                                    "s": "TVC:AU10Y"
                                                }
                                            ]
                                        },
                                        {
                                            "title": "Metals",
                                            "symbols": [{
                                                    "s": "HAN:OD73"
                                                },
                                                {
                                                    "s": "MUN:XMWJ"
                                                },
                                                {
                                                    "s": "NASDAQ:TMC"
                                                },
                                                {
                                                    "s": "HAM:9GAK"
                                                },
                                                {
                                                    "s": "TRADEGATE:XMWJ"
                                                },
                                                {
                                                    "s": "CMSA"
                                                }
                                            ]
                                        },
                                        {
                                            "title": "Energy",
                                            "symbols": [{
                                                    "s": "FWB:SQ0A"
                                                },
                                                {
                                                    "s": "NASDAQ:ENPH"
                                                },
                                                {
                                                    "s": "NASDAQ:EFOI"
                                                },
                                                {
                                                    "s": "TSX:INE.DB.B"
                                                },
                                                {
                                                    "s": "AMEX:UUUU"
                                                },
                                                {
                                                    "s": "BSE:ENERGY"
                                                },
                                                {
                                                    "s": "AMEX:XLE"
                                                }
                                            ]
                                        },
                                        {
                                            "title": "Indices",
                                            "symbols": [{
                                                    "s": "FOREXCOM:SPXUSD"
                                                },
                                                {
                                                    "s": "FOREXCOM:NSXUSD"
                                                },
                                                {
                                                    "s": "FOREXCOM:DJI"
                                                },
                                                {
                                                    "s": "CRYPTOCAP:TOTAL"
                                                },
                                                {
                                                    "s": "NASDAQ:NDX"
                                                },
                                                {
                                                    "s": "INDEX:NKY"
                                                },
                                                {
                                                    "s": "INDEX:DEU40"
                                                }
                                            ]
                                        },
                                        {
                                            "title": "Commodities",
                                            "symbols": [{
                                                    "s": "COMEX:GC1!"
                                                },
                                                {
                                                    "s": "CME_MINI:ES1!"
                                                },
                                                {
                                                    "s": "CME:BTC1!"
                                                },
                                                {
                                                    "s": "NYMEX:NG1!"
                                                },
                                                {
                                                    "s": "CME_MINI:NQ1!"
                                                },
                                                {
                                                    "s": "CBOT:ZC1!"
                                                },
                                                {
                                                    "s": "NYMEX:CL1!"
                                                }
                                            ]
                                        }
                                    ]
                                }
                            </script>
                        </div>
                        <!-- TradingView Widget END -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end conditions -->


    <!-- start platform -->
    <section class="platform" id="home_platform_section">
        <div class="platform-picture">
            <picture id="platform-picture">
                <!-- <source media="(max-width: 768px)" srcset="wp-content/themes/fxhelios/assets/img/home/platform768.png">
                <source media="(max-width: 992px)" srcset="wp-content/themes/fxhelios/assets/img/home/platform992.jpg">
                <source media="(max-width: 1024px)" srcset="wp-content/themes/fxhelios/assets/img/home/platform1024.jpg">
                <source media="(max-width: 1440px)" srcset="wp-content/themes/fxhelios/assets/img/home/platform1440.jpg">
                <source media="(max-width: 1600px)" srcset="wp-content/themes/fxhelios/assets/img/home/platform1600.jpg">
                <source media="(max-width: 1920px)" srcset="wp-content/themes/fxhelios/assets/img/home/platform1920.jpg"> -->
                <img srcset="wp-content/themes/fxhelios/assets/img/home/platform3200.png" alt="platform">
            </picture>
        </div>
        <div class="platform-center">
            <h2 class="platform-title"><span class="rz-VIP FX"></span>Trading Platform</h2>
        </div>
        <div class="platform-all">
            <div class="platform-left">
                <div class="platform-row">
                    <p class="platform-desc">1-click trading & trade from charts</p>
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="41" viewbox="0 0 40 41" fill="none">
                            <path d="M9.16602 37.168V13.0013C9.16602 12.1172 9.5172 11.2694 10.1423 10.6443C10.7674 10.0192 11.6153 9.66797 12.4993 9.66797C13.3834 9.66797 14.2312 10.0192 14.8564 10.6443C15.4815 11.2694 15.8327 12.1172 15.8327 13.0013V29.668L34.9994 33.8346V37.168" stroke="$stroke-primelight" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--primelight"></path>
                            <path d="M9.16634 21.5423C5.75217 20.209 3.33301 16.8873 3.33301 13.0007C3.33301 7.93815 7.43717 3.83398 12.4997 3.83398C17.5622 3.83398 21.6663 7.93815 21.6663 13.0007C21.6663 16.8873 19.2472 20.209 15.833 21.5423" stroke="$stroke-primelight" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--primelight"></path>
                        </svg>
                    </div>
                </div>
                <div class="platform-row">
                    <p class="platform-desc">multi-window mode</p>
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="41" viewbox="0 0 40 41" fill="none">
                            <path d="M30.633 3.83398H4.03301C3.84736 3.83398 3.66931 3.90773 3.53803 4.03901C3.40676 4.17029 3.33301 4.34833 3.33301 4.53398V31.134C3.33301 31.3196 3.40676 31.4977 3.53803 31.629C3.66931 31.7602 3.84736 31.834 4.03301 31.834H30.633C30.8187 31.834 30.9967 31.7602 31.128 31.629C31.2593 31.4977 31.333 31.3196 31.333 31.134V4.53398C31.333 4.34833 31.2593 4.17029 31.128 4.03901C30.9967 3.90773 30.8187 3.83398 30.633 3.83398ZM12.433 30.434H4.73301V5.23398H12.433V30.434ZM29.933 30.434H13.833V18.534H29.933V30.434ZM29.933 17.134H13.833V5.23398H29.933V17.134Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                        </svg>
                    </div>
                </div>
                <div class="platform-row">
                    <p class="platform-desc">trailing stop</p>
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="41" viewbox="0 0 40 41" fill="none">
                            <path d="M36.8129 20.3438C36.4603 16.127 34.5364 12.1967 31.4225 9.33162C28.3085 6.46658 24.2319 4.87595 20.0004 4.875C15.769 4.87595 11.6923 6.46658 8.57841 9.33162C5.46448 12.1967 3.54056 16.127 3.18794 20.3438C3.16336 20.6015 3.19384 20.8616 3.27734 21.1067C3.36085 21.3519 3.49548 21.5764 3.67231 21.7656C3.84703 21.9566 4.05939 22.1093 4.29604 22.2142C4.53268 22.3191 4.78847 22.3738 5.04731 22.375H19.3754V31.75C19.3754 32.9103 19.8364 34.0231 20.6568 34.8436C21.4773 35.6641 22.5901 36.125 23.7504 36.125C24.9108 36.125 26.0236 35.6641 26.844 34.8436C27.6645 34.0231 28.1254 32.9103 28.1254 31.75C28.1254 31.5842 28.0596 31.4253 27.9424 31.3081C27.8252 31.1908 27.6662 31.125 27.5004 31.125C27.3347 31.125 27.1757 31.1908 27.0585 31.3081C26.9413 31.4253 26.8754 31.5842 26.8754 31.75C26.8754 32.5788 26.5462 33.3737 25.9601 33.9597C25.3741 34.5458 24.5792 34.875 23.7504 34.875C22.9216 34.875 22.1268 34.5458 21.5407 33.9597C20.9547 33.3737 20.6254 32.5788 20.6254 31.75V22.375H34.9536C35.2124 22.3738 35.4682 22.3191 35.7048 22.2142C35.9415 22.1093 36.1539 21.9566 36.3286 21.7656C36.5054 21.5764 36.64 21.3519 36.7235 21.1067C36.807 20.8616 36.8375 20.6015 36.8129 20.3438ZM14.3911 21.125C14.5786 12.375 18.7036 7.625 20.0004 6.34375C21.2973 7.625 25.4223 12.375 25.6098 21.125H14.3911ZM4.59419 20.9219C4.53442 20.8569 4.48839 20.7804 4.45886 20.6972C4.42933 20.614 4.4169 20.5256 4.42231 20.4375C4.73308 16.811 6.29765 13.4062 8.84698 10.8084C11.3963 8.21056 14.7711 6.58214 18.3911 6.20312C16.5629 8.28125 13.2973 13.0781 13.1254 21.125H5.04731C4.96207 21.123 4.87808 21.104 4.80027 21.0691C4.72246 21.0342 4.6524 20.9842 4.59419 20.9219ZM35.4067 20.9219C35.3485 20.9842 35.2784 21.0342 35.2006 21.0691C35.1228 21.104 35.0388 21.123 34.9536 21.125H26.8754C26.7036 13.0781 23.4379 8.28125 21.6098 6.20312C25.2298 6.58214 28.6046 8.21056 31.1539 10.8084C33.7032 13.4062 35.2678 16.811 35.5786 20.4375C35.584 20.5256 35.5716 20.614 35.542 20.6972C35.5125 20.7804 35.4665 20.8569 35.4067 20.9219Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                        </svg>
                    </div>
                </div>
                <div class="platform-row">
                    <p class="platform-desc">6 chart types and 8 timeframes</p>
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="41" viewbox="0 0 40 41" fill="none">
                            <path d="M18.75 10.5H15V8H12.5V25.5H8.75V28H12.5V30.5H15V13H18.75V10.5ZM33.75 13H30V8H27.5V23H23.75V25.5H27.5V30.5H30V15.5H33.75V13Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                            <path d="M37.5 38H5C4.33696 38 3.70107 37.7366 3.23223 37.2678C2.76339 36.7989 2.5 36.163 2.5 35.5V3H5V35.5H37.5V38Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                        </svg>
                    </div>
                </div>
                <div class="platform-row">
                    <p class="platform-desc">60+ preinstalled technical indicators</p>
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="41" viewbox="0 0 40 41" fill="none">
                            <path d="M36.25 23.048L33.485 20.0805L31.5858 23.2263L28.915 22.158L22.7425 23.7013L18.7067 22.2763L13.7208 23.7013L11.8808 17.113L9.86333 21.4455L7.25167 15.5105L3.75 27.1038L6.3025 24.5322L9.56667 25.0663L10.5158 26.1938L15.3833 26.3722L18.4692 25.7188L23.9292 26.6688L28.7367 25.6597L33.01 26.0755L36.25 25.6597M3.75 10.9863V30.013H36.25" stroke="$stroke-primelight" stroke-width="0.833333" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--primelight"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="platform-right">
                <div class="platform-row">
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                            <path d="M35.625 32.5C35.625 32.6658 35.5592 32.8247 35.4419 32.9419C35.3247 33.0592 35.1658 33.125 35 33.125H5C4.83424 33.125 4.67527 33.0592 4.55806 32.9419C4.44085 32.8247 4.375 32.6658 4.375 32.5V7.5C4.375 7.33424 4.44085 7.17527 4.55806 7.05806C4.67527 6.94085 4.83424 6.875 5 6.875C5.16576 6.875 5.32473 6.94085 5.44194 7.05806C5.55915 7.17527 5.625 7.33424 5.625 7.5V23.625L14.5938 15.7812C14.6996 15.6853 14.8359 15.6295 14.9787 15.6238C15.1215 15.6181 15.2618 15.6628 15.375 15.75L24.9688 22.9531L34.5938 14.5312C34.7204 14.4462 34.8737 14.4104 35.0248 14.4306C35.176 14.4508 35.3146 14.5256 35.4145 14.6408C35.5143 14.756 35.5686 14.9038 35.5671 15.0563C35.5656 15.2088 35.5084 15.3555 35.4062 15.4688L25.4062 24.2188C25.3004 24.3148 25.1641 24.3705 25.0213 24.3762C24.8785 24.3819 24.7382 24.3372 24.625 24.25L15.0312 17.0469L5.625 25.2812V31.875H35C35.1658 31.875 35.3247 31.9408 35.4419 32.0581C35.5592 32.1753 35.625 32.3342 35.625 32.5Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                        </svg>
                    </div>
                    <p class="platform-desc">useful trading widgets</p>
                </div>
                <div class="platform-row">
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                            <path d="M10.8945 3.75001H29.1061C29.3879 3.74935 29.667 3.80436 29.9275 3.91188C30.1879 4.0194 30.4245 4.17731 30.6238 4.37655C30.823 4.57578 30.9809 4.81242 31.0884 5.07286C31.1959 5.3333 31.251 5.61241 31.2503 5.89417L30.8636 18.325H8.98614L8.7503 5.89417C8.7303 4.70667 9.70697 3.75001 10.8945 3.75001Z" stroke="$stroke-primelight" stroke-width="0.833333" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--primelight"></path>
                            <path d="M30.8637 18.3242V22.1842C31.007 23.7551 29.0862 23.7359 27.8404 23.7426C23.262 23.7659 22.312 25.8817 22.4495 28.1517C22.5787 30.2951 22.6137 30.5667 22.6429 31.7759C22.7137 34.6817 21.3137 36.2492 19.9245 36.2492C18.5354 36.2492 17.1362 34.6826 17.207 31.7759C17.2362 30.5667 17.2704 30.2951 17.4004 28.1517C17.537 25.8817 16.587 23.7659 12.0087 23.7426C10.7629 23.7359 8.84202 23.7551 8.98619 22.1842V18.3242" stroke="$stroke-primelight" stroke-width="0.833333" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--primelight"></path>
                        </svg>
                    </div>
                    <p class="platform-desc">dark/light themes</p>
                </div>
                <div class="platform-row">
                    <div class="platform-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                            <path d="M34.9071 30.7193C34.8909 31.2944 34.7594 31.8604 34.5203 32.3837C34.2811 32.907 33.9393 33.3769 33.5151 33.7655C33.0908 34.1541 32.5928 34.4536 32.0506 34.646C31.5084 34.8385 30.9331 34.9201 30.3588 34.8859C26.7705 34.9059 23.1805 34.8859 19.5921 34.8859C19.3711 34.8859 19.1591 34.7981 19.0029 34.6419C18.8466 34.4856 18.7588 34.2736 18.7588 34.0526C18.7588 33.8316 18.8466 33.6196 19.0029 33.4633C19.1591 33.3071 19.3711 33.2193 19.5921 33.2193C23.2588 33.2193 26.9255 33.2726 30.5921 33.2193C32.4371 33.1926 33.2405 31.8059 33.2405 30.1559V9.3826C33.2531 8.85808 33.1052 8.34221 32.8166 7.90406C32.5279 7.46591 32.1124 7.12639 31.6255 6.93093C31.05 6.77404 30.4513 6.72043 29.8571 6.7726H19.5921C19.3711 6.7726 19.1591 6.6848 19.0029 6.52852C18.8466 6.37224 18.7588 6.16028 18.7588 5.93927C18.7588 5.71825 18.8466 5.50629 19.0029 5.35001C19.1591 5.19373 19.3711 5.10593 19.5921 5.10593C23.3005 5.10593 27.0338 4.96427 30.7388 5.10593C31.306 5.12005 31.8647 5.24689 32.3824 5.47905C32.9001 5.71122 33.3664 6.04408 33.7542 6.45823C34.142 6.87239 34.4435 7.35956 34.6411 7.89138C34.8388 8.42321 34.9286 8.98904 34.9055 9.55593L34.9071 30.7193Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                            <path d="M26.323 20.5898C26.4636 20.4524 26.546 20.2662 26.553 20.0698C26.558 20.0467 26.5613 20.0233 26.563 19.9998C26.5613 19.9768 26.558 19.9539 26.553 19.9314C26.5471 19.7342 26.4646 19.5471 26.323 19.4098L20.208 13.2964C20.0508 13.1446 19.8403 13.0606 19.6218 13.0625C19.4033 13.0644 19.1943 13.1521 19.0398 13.3066C18.8853 13.4611 18.7977 13.6701 18.7958 13.8886C18.7939 14.1071 18.8779 14.3176 19.0297 14.4748L23.723 19.1664H5.81966C5.59865 19.1664 5.38669 19.2542 5.23041 19.4105C5.07413 19.5668 4.98633 19.7787 4.98633 19.9998C4.98633 20.2208 5.07413 20.4327 5.23041 20.589C5.38669 20.7453 5.59865 20.8331 5.81966 20.8331H23.723L19.0297 25.5248C18.8779 25.6819 18.7939 25.8924 18.7958 26.1109C18.7977 26.3294 18.8853 26.5384 19.0398 26.6929C19.1943 26.8474 19.4033 26.9351 19.6218 26.937C19.8403 26.9389 20.0508 26.8549 20.208 26.7031L26.323 20.5898Z" fill="$fill-primelight" class="svg-fill--primelight"></path>
                        </svg>
                    </div>
                    <p class="platform-desc">fast sign-up</p>
                </div>
            </div>
        </div>
        <div class="platform-btn">
            <a href="<?=BASE_URL?>" class="register-btn" data-link="reg">Register<span class="btn_triangle"></span></a>
        </div>
    </section>
    <!-- end platform -->

    <!-- start unlimited -->
    <section class="platform-unlimited">
        <div class="container-main">
            <div class="platform-block">
                <h2 class="platform-title">unlimited possibilities</h2>
                <p class="platform-subtitle">Experience over 5 years of excellence and innovation in online trading as we offer premium access to financial markets through our advanced execution model. With CFDs available on thousands of instruments across 7 asset classes, explore the world of online trading with us.</p>
            </div>
            <div class="brand-row">
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <path d="M30 51.25H30.0002C35.6341 51.2438 41.0354 49.0029 45.0192 45.0192C49.0029 41.0354 51.2438 35.6341 51.25 30.0002V30C51.25 25.7971 50.0037 21.6887 47.6687 18.1941C45.3338 14.6996 42.015 11.9759 38.132 10.3676C34.2491 8.7592 29.9764 8.33838 25.8543 9.15831C21.7322 9.97825 17.9459 12.0021 14.974 14.974C12.0021 17.9458 9.97826 21.7322 9.15832 25.8543C8.33839 29.9764 8.75921 34.2491 10.3676 38.132C11.9759 42.015 14.6996 45.3337 18.1941 47.6687C21.6887 50.0037 25.7972 51.25 30 51.25ZM27.1875 28.75L32.8119 28.75C32.8121 28.75 32.8122 28.75 32.8124 28.75C34.3853 28.7561 35.8919 29.3837 37.0041 30.4959C38.1163 31.608 38.7438 33.1147 38.75 34.6875C38.7438 36.2603 38.1163 37.767 37.0041 38.8791C35.8918 39.9914 34.3849 40.619 32.8119 40.625H31.4063H31.25V40.7812V43.125C31.25 43.4565 31.1183 43.7745 30.8839 44.0089C30.6495 44.2433 30.3315 44.375 30 44.375C29.6685 44.375 29.3505 44.2433 29.1161 44.0089C28.8817 43.7745 28.75 43.4565 28.75 43.125V40.7812V40.625H28.5938H24.375C24.0435 40.625 23.7255 40.4933 23.4911 40.2589C23.2567 40.0245 23.125 39.7065 23.125 39.375C23.125 39.0435 23.2567 38.7255 23.4911 38.4911C23.7255 38.2567 24.0435 38.125 24.375 38.125H32.8125C33.7242 38.125 34.5985 37.7628 35.2432 37.1182C35.8878 36.4735 36.25 35.5992 36.25 34.6875C36.25 33.7758 35.8878 32.9015 35.2432 32.2568C34.5985 31.6122 33.7242 31.25 32.8125 31.25H27.1875C25.6128 31.25 24.1026 30.6244 22.9891 29.5109C21.8756 28.3974 21.25 26.8872 21.25 25.3125C21.25 23.7378 21.8756 22.2276 22.9891 21.1141C24.1026 20.0006 25.6128 19.375 27.1875 19.375H28.5938H28.75V19.2188V16.875C28.75 16.5435 28.8817 16.2255 29.1161 15.9911C29.3505 15.7567 29.6685 15.625 30 15.625C30.3315 15.625 30.6495 15.7567 30.8839 15.9911C31.1183 16.2255 31.25 16.5435 31.25 16.875V19.2188V19.375H31.4063H35.625C35.9565 19.375 36.2745 19.5067 36.5089 19.7411C36.7433 19.9755 36.875 20.2935 36.875 20.625C36.875 20.9565 36.7433 21.2745 36.5089 21.5089C36.2745 21.7433 35.9565 21.875 35.625 21.875H27.1875C26.2758 21.875 25.4015 22.2372 24.7568 22.8818C24.1122 23.5265 23.75 24.4008 23.75 25.3125C23.75 26.2242 24.1122 27.0985 24.7568 27.7432C25.4015 28.3878 26.2758 28.75 27.1875 28.75ZM16.8052 10.2526C20.7108 7.64294 25.3026 6.25003 29.9999 6.25C36.295 6.26235 42.3288 8.76855 46.7801 13.2199C51.2315 17.6713 53.7377 23.7051 53.75 30.0003C53.75 34.6975 52.357 39.2892 49.7474 43.1948C47.1377 47.1005 43.4285 50.1446 39.0887 51.9421C34.749 53.7397 29.9737 54.2101 25.3666 53.2937C20.7596 52.3773 16.5277 50.1153 13.2062 46.7938C9.88473 43.4723 7.62276 39.2404 6.70636 34.6334C5.78996 30.0263 6.26029 25.251 8.05787 20.9113C9.85545 16.5715 12.8995 12.8623 16.8052 10.2526Z" fill="$fill-second" stroke="$stroke-second" stroke-width="0.3125" class="svg-fill--second"></path>
                        </svg>
                        <p class="brand-big">Forex</p>
                        <p class="brand-small">Trade 70 currency pairs, including major, minor, and exotic options, with competitive trading conditions</p>
                    </a>
                </div>
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <mask id="path-1-inside-1_922_17174" fill="$fill-second" class="svg-fill--second">
                                <path d="M30 54.8341C25.0882 54.8341 20.2866 53.3775 16.2025 50.6486C12.1184 47.9197 8.9352 44.041 7.0555 39.503C5.1758 34.965 4.68398 29.9715 5.64225 25.154C6.60051 20.3365 8.96582 15.9113 12.4391 12.4381C15.9123 8.96484 20.3375 6.59954 25.155 5.64127C29.9725 4.68301 34.966 5.17482 39.504 7.05453C44.042 8.93423 47.9207 12.1174 50.6496 16.2015C53.3785 20.2856 54.835 25.0872 54.835 29.9991C54.8278 36.5835 52.2089 42.8961 47.553 47.552C42.8971 52.2079 36.5845 54.8268 30 54.8341ZM30 7.66407C25.5826 7.66407 21.2644 8.974 17.5914 11.4282C13.9184 13.8824 11.0557 17.3707 9.3652 21.4518C7.67472 25.533 7.23241 30.0238 8.09421 34.3564C8.95601 38.689 11.0832 42.6687 14.2068 45.7923C17.3304 48.9159 21.3101 51.0431 25.6427 51.9049C29.9753 52.7667 34.4661 52.3244 38.5473 50.6339C42.6285 48.9434 46.1167 46.0807 48.5709 42.4077C51.0251 38.7348 52.335 34.4165 52.335 29.9991C52.3284 24.0775 49.9732 18.4003 45.786 14.2132C41.5988 10.026 35.9216 7.67069 30 7.66407Z">
                                </path>
                            </mask>
                            <path d="M30 54.8341C25.0882 54.8341 20.2866 53.3775 16.2025 50.6486C12.1184 47.9197 8.9352 44.041 7.0555 39.503C5.1758 34.965 4.68398 29.9715 5.64225 25.154C6.60051 20.3365 8.96582 15.9113 12.4391 12.4381C15.9123 8.96484 20.3375 6.59954 25.155 5.64127C29.9725 4.68301 34.966 5.17482 39.504 7.05453C44.042 8.93423 47.9207 12.1174 50.6496 16.2015C53.3785 20.2856 54.835 25.0872 54.835 29.9991C54.8278 36.5835 52.2089 42.8961 47.553 47.552C42.8971 52.2079 36.5845 54.8268 30 54.8341ZM30 7.66407C25.5826 7.66407 21.2644 8.974 17.5914 11.4282C13.9184 13.8824 11.0557 17.3707 9.3652 21.4518C7.67472 25.533 7.23241 30.0238 8.09421 34.3564C8.95601 38.689 11.0832 42.6687 14.2068 45.7923C17.3304 48.9159 21.3101 51.0431 25.6427 51.9049C29.9753 52.7667 34.4661 52.3244 38.5473 50.6339C42.6285 48.9434 46.1167 46.0807 48.5709 42.4077C51.0251 38.7348 52.335 34.4165 52.335 29.9991C52.3284 24.0775 49.9732 18.4003 45.786 14.2132C41.5988 10.026 35.9216 7.67069 30 7.66407Z" fill="$fill-second" class="svg-fill--second"></path>
                            <path d="M30 54.8341V58.1674L30.0037 58.1674L30 54.8341ZM54.835 29.9991L58.1684 30.0028V29.9991H54.835ZM30 7.66407L30.0038 4.33074H30V7.66407ZM52.335 29.9991H55.6684L55.6684 29.9953L52.335 29.9991ZM30 51.5007C25.7474 51.5007 21.5903 50.2397 18.0544 47.877L14.3506 53.4202C18.9828 56.5154 24.4289 58.1674 30 58.1674V51.5007ZM18.0544 47.877C14.5184 45.5144 11.7625 42.1563 10.1351 38.2274L3.9759 40.7786C6.1079 45.9257 9.7183 50.325 14.3506 53.4202L18.0544 47.877ZM10.1351 38.2274C8.50769 34.2985 8.08189 29.9752 8.91153 25.8043L2.37296 24.5037C1.28608 29.9678 1.84391 35.6315 3.9759 40.7786L10.1351 38.2274ZM8.91153 25.8043C9.74118 21.6334 11.789 17.8022 14.7961 14.7951L10.082 10.0811C6.14262 14.0205 3.45984 19.0396 2.37296 24.5037L8.91153 25.8043ZM14.7961 14.7951C17.8031 11.788 21.6344 9.7402 25.8053 8.91056L24.5047 2.37199C19.0406 3.45887 14.0214 6.14164 10.082 10.0811L14.7961 14.7951ZM25.8053 8.91056C29.9762 8.08091 34.2995 8.50671 38.2284 10.1341L40.7796 3.97493C35.6325 1.84293 29.9688 1.28511 24.5047 2.37199L25.8053 8.91056ZM38.2284 10.1341C42.1573 11.7615 45.5154 14.5175 47.878 18.0534L53.4212 14.3496C50.326 9.71733 45.9267 6.10692 40.7796 3.97493L38.2284 10.1341ZM47.878 18.0534C50.2407 21.5893 51.5017 25.7464 51.5017 29.9991H58.1684C58.1684 24.4279 56.5163 18.9818 53.4212 14.3496L47.878 18.0534ZM51.5017 29.9954C51.4954 35.697 49.2276 41.1633 45.196 45.195L49.91 49.909C55.1901 44.6289 58.1601 37.47 58.1684 30.0028L51.5017 29.9954ZM45.196 45.195C41.1643 49.2267 35.698 51.4944 29.9964 51.5007L30.0037 58.1674C37.4709 58.1591 44.6299 55.1892 49.91 49.909L45.196 45.195ZM30 4.33074C24.9233 4.33074 19.9606 5.83616 15.7395 8.65663L19.4433 14.1998C22.5681 12.1118 26.2419 10.9974 30 10.9974V4.33074ZM15.7395 8.65663C11.5184 11.4771 8.22838 15.486 6.2856 20.1762L12.4448 22.7274C13.883 19.2553 16.3185 16.2877 19.4433 14.1998L15.7395 8.65663ZM6.2856 20.1762C4.34283 24.8665 3.83451 30.0275 4.82493 35.0067L11.3635 33.7061C10.6303 30.0202 11.0066 26.1995 12.4448 22.7274L6.2856 20.1762ZM4.82493 35.0067C5.81534 39.9859 8.26002 44.5595 11.8498 48.1493L16.5638 43.4353C13.9064 40.7778 12.0967 37.3921 11.3635 33.7061L4.82493 35.0067ZM11.8498 48.1493C15.4396 51.7391 20.0132 54.1838 24.9924 55.1742L26.293 48.6356C22.607 47.9024 19.2213 46.0927 16.5638 43.4353L11.8498 48.1493ZM24.9924 55.1742C29.9716 56.1646 35.1326 55.6563 39.8229 53.7135L37.2717 47.5543C33.7996 48.9925 29.979 49.3688 26.293 48.6356L24.9924 55.1742ZM39.8229 53.7135C44.5132 51.7707 48.522 48.4808 51.3425 44.2596L45.7994 40.5558C43.7114 43.6806 40.7438 46.1161 37.2717 47.5543L39.8229 53.7135ZM51.3425 44.2596C54.163 40.0385 55.6684 35.0758 55.6684 29.9991H49.0017C49.0017 33.7572 47.8873 37.431 45.7994 40.5558L51.3425 44.2596ZM55.6684 29.9953C55.6608 23.191 52.9544 16.6675 48.143 11.8561L43.4289 16.5702C46.9919 20.1332 48.9961 24.964 49.0017 30.0028L55.6684 29.9953ZM48.143 11.8561C43.3316 7.04473 36.8081 4.33835 30.0038 4.33074L29.9963 10.9974C35.0351 11.003 39.866 13.0072 43.4289 16.5702L48.143 11.8561Z" fill="$fill-second" mask="url(#path-1-inside-1_922_17174)" class="svg-fill--second">
                            </path>
                            <mask id="path-3-inside-2_922_17174" fill="$fill-second">
                                <path d="M35.7 29.4508C36.3136 28.7237 36.7063 27.8362 36.8318 26.893C36.9572 25.9499 36.8102 24.9906 36.408 24.1284C36.0058 23.2662 35.3652 22.5371 34.562 22.0272C33.7588 21.5172 32.8264 21.2478 31.875 21.2508H31.25V18.6758C31.2376 18.355 31.0996 18.052 30.8657 17.8322C30.6318 17.6123 30.3209 17.4933 30 17.5008C29.8406 17.4951 29.6816 17.5211 29.5323 17.5772C29.383 17.6333 29.2463 17.7184 29.1301 17.8277C29.0138 17.9369 28.9204 18.0681 28.8552 18.2137C28.7899 18.3593 28.7542 18.5163 28.75 18.6758V21.2508H25.625C24.962 21.2508 24.3261 21.5142 23.8572 21.983C23.3884 22.4518 23.125 23.0877 23.125 23.7508V36.2508C23.125 36.9138 23.3884 37.5497 23.8572 38.0185C24.3261 38.4874 24.962 38.7508 25.625 38.7508H28.75V41.3258C28.7542 41.4852 28.7899 41.6423 28.8552 41.7878C28.9204 41.9334 29.0138 42.0646 29.1301 42.1738C29.2463 42.2831 29.383 42.3682 29.5323 42.4243C29.6816 42.4805 29.8406 42.5064 30 42.5008C30.3209 42.5082 30.6318 42.3892 30.8657 42.1693C31.0996 41.9495 31.2376 41.6465 31.25 41.3258V38.7508H33.125C34.4499 38.7468 35.7193 38.2188 36.6562 37.2819C37.593 36.3451 38.121 35.0756 38.125 33.7508C38.1195 32.887 37.8939 32.0389 37.4696 31.2866C37.0453 30.5342 36.4363 29.9024 35.7 29.4508ZM25.625 23.7508H31.875C32.538 23.7508 33.1739 24.0142 33.6428 24.483C34.1116 24.9518 34.375 25.5877 34.375 26.2508C34.375 26.9138 34.1116 27.5497 33.6428 28.0185C33.1739 28.4874 32.538 28.7508 31.875 28.7508H25.625V23.7508ZM33.125 36.2508H25.625V31.2508H33.125C33.788 31.2508 34.4239 31.5142 34.8928 31.983C35.3616 32.4518 35.625 33.0877 35.625 33.7508C35.625 34.4138 35.3616 35.0497 34.8928 35.5185C34.4239 35.9874 33.788 36.2508 33.125 36.2508Z" class="svg-fill--second"></path>
                            </mask>
                            <path d="M35.7 29.4508C36.3136 28.7237 36.7063 27.8362 36.8318 26.893C36.9572 25.9499 36.8102 24.9906 36.408 24.1284C36.0058 23.2662 35.3652 22.5371 34.562 22.0272C33.7588 21.5172 32.8264 21.2478 31.875 21.2508H31.25V18.6758C31.2376 18.355 31.0996 18.052 30.8657 17.8322C30.6318 17.6123 30.3209 17.4933 30 17.5008C29.8406 17.4951 29.6816 17.5211 29.5323 17.5772C29.383 17.6333 29.2463 17.7184 29.1301 17.8277C29.0138 17.9369 28.9204 18.0681 28.8552 18.2137C28.7899 18.3593 28.7542 18.5163 28.75 18.6758V21.2508H25.625C24.962 21.2508 24.3261 21.5142 23.8572 21.983C23.3884 22.4518 23.125 23.0877 23.125 23.7508V36.2508C23.125 36.9138 23.3884 37.5497 23.8572 38.0185C24.3261 38.4874 24.962 38.7508 25.625 38.7508H28.75V41.3258C28.7542 41.4852 28.7899 41.6423 28.8552 41.7878C28.9204 41.9334 29.0138 42.0646 29.1301 42.1738C29.2463 42.2831 29.383 42.3682 29.5323 42.4243C29.6816 42.4805 29.8406 42.5064 30 42.5008C30.3209 42.5082 30.6318 42.3892 30.8657 42.1693C31.0996 41.9495 31.2376 41.6465 31.25 41.3258V38.7508H33.125C34.4499 38.7468 35.7193 38.2188 36.6562 37.2819C37.593 36.3451 38.121 35.0756 38.125 33.7508C38.1195 32.887 37.8939 32.0389 37.4696 31.2866C37.0453 30.5342 36.4363 29.9024 35.7 29.4508ZM25.625 23.7508H31.875C32.538 23.7508 33.1739 24.0142 33.6428 24.483C34.1116 24.9518 34.375 25.5877 34.375 26.2508C34.375 26.9138 34.1116 27.5497 33.6428 28.0185C33.1739 28.4874 32.538 28.7508 31.875 28.7508H25.625V23.7508ZM33.125 36.2508H25.625V31.2508H33.125C33.788 31.2508 34.4239 31.5142 34.8928 31.983C35.3616 32.4518 35.625 33.0877 35.625 33.7508C35.625 34.4138 35.3616 35.0497 34.8928 35.5185C34.4239 35.9874 33.788 36.2508 33.125 36.2508Z" fill="$fill-second" class="svg-fill--second"></path>
                            <path d="M35.7 29.4508L33.1526 27.301L30.6515 30.2646L33.9572 32.2922L35.7 29.4508ZM31.875 21.2508V24.5841L31.8852 24.5841L31.875 21.2508ZM31.25 21.2508H27.9167V24.5841H31.25V21.2508ZM31.25 18.6758H34.5833V18.6114L34.5809 18.5471L31.25 18.6758ZM30 17.5008L29.8815 20.832L29.9795 20.8355L30.0775 20.8332L30 17.5008ZM28.75 18.6758L25.4178 18.5882L25.4167 18.6319V18.6758H28.75ZM28.75 21.2508V24.5841H32.0833V21.2508H28.75ZM28.75 38.7508H32.0833V35.4174H28.75V38.7508ZM28.75 41.3258H25.4167V41.3696L25.4178 41.4134L28.75 41.3258ZM30 42.5008L30.0775 39.1683L29.9795 39.166L29.8815 39.1695L30 42.5008ZM31.25 41.3258L34.5809 41.4544L34.5833 41.3901V41.3258H31.25ZM31.25 38.7508V35.4174H27.9167V38.7508H31.25ZM33.125 38.7508V42.0841L33.135 42.0841L33.125 38.7508ZM38.125 33.7508L41.4583 33.7607L41.4584 33.7451L41.4583 33.7295L38.125 33.7508ZM25.625 23.7508V20.4174H22.2917V23.7508H25.625ZM25.625 28.7508H22.2917V32.0841H25.625V28.7508ZM25.625 36.2508H22.2917V39.5841H25.625V36.2508ZM25.625 31.2508V27.9174H22.2917V31.2508H25.625ZM38.2474 31.6006C39.2713 30.3873 39.9267 28.9063 40.136 27.3326L33.5275 26.4535C33.486 26.766 33.3559 27.0601 33.1526 27.301L38.2474 31.6006ZM40.136 27.3326C40.3453 25.7588 40.0999 24.1581 39.4288 22.7193L33.3871 25.5375C33.5204 25.8232 33.5691 26.141 33.5275 26.4535L40.136 27.3326ZM39.4288 22.7193C38.7577 21.2805 37.6888 20.0639 36.3485 19.213L32.7755 24.8413C33.0416 25.0103 33.2539 25.2518 33.3871 25.5375L39.4288 22.7193ZM36.3485 19.213C35.0082 18.3621 33.4524 17.9126 31.8648 17.9174L31.8852 24.5841C32.2005 24.5831 32.5094 24.6724 32.7755 24.8413L36.3485 19.213ZM31.875 17.9174H31.25V24.5841H31.875V17.9174ZM34.5833 21.2508V18.6758H27.9167V21.2508H34.5833ZM34.5809 18.5471C34.5347 17.3519 34.0203 16.2227 33.1487 15.4034L28.5827 20.2609C28.1789 19.8814 27.9405 19.3582 27.9191 18.8044L34.5809 18.5471ZM33.1487 15.4034C32.2772 14.5842 31.1184 14.1405 29.9225 14.1683L30.0775 20.8332C29.5234 20.8461 28.9865 20.6405 28.5827 20.2609L33.1487 15.4034ZM30.1185 14.1695C29.519 14.1482 28.9212 14.2459 28.3597 14.4569L30.7049 20.6975C30.442 20.7962 30.1622 20.842 29.8815 20.832L30.1185 14.1695ZM28.3597 14.4569C27.7982 14.6679 27.2841 14.9881 26.847 15.3989L31.4131 20.2564C31.2085 20.4488 30.9678 20.5987 30.7049 20.6975L28.3597 14.4569ZM26.847 15.3989C26.41 15.8098 26.0586 16.3031 25.8133 16.8505L31.897 19.5769C31.7822 19.8331 31.6177 20.0641 31.4131 20.2564L26.847 15.3989ZM25.8133 16.8505C25.568 17.3979 25.4336 17.9885 25.4178 18.5882L32.0822 18.7634C32.0748 19.0441 32.0119 19.3206 31.897 19.5769L25.8133 16.8505ZM25.4167 18.6758V21.2508H32.0833V18.6758H25.4167ZM28.75 17.9174H25.625V24.5841H28.75V17.9174ZM25.625 17.9174C24.0779 17.9174 22.5942 18.532 21.5002 19.626L26.2143 24.34C26.058 24.4963 25.846 24.5841 25.625 24.5841V17.9174ZM21.5002 19.626C20.4063 20.7199 19.7917 22.2037 19.7917 23.7508H26.4583C26.4583 23.9718 26.3705 24.1837 26.2143 24.34L21.5002 19.626ZM19.7917 23.7508V36.2508H26.4583V23.7508H19.7917ZM19.7917 36.2508C19.7917 37.7979 20.4063 39.2816 21.5002 40.3755L26.2143 35.6615C26.3705 35.8178 26.4583 36.0297 26.4583 36.2508H19.7917ZM21.5002 40.3755C22.5942 41.4695 24.0779 42.0841 25.625 42.0841V35.4174C25.846 35.4174 26.058 35.5052 26.2143 35.6615L21.5002 40.3755ZM25.625 42.0841H28.75V35.4174H25.625V42.0841ZM25.4167 38.7508V41.3258H32.0833V38.7508H25.4167ZM25.4178 41.4134C25.4336 42.013 25.568 42.6036 25.8133 43.151L31.897 40.4247C32.0119 40.6809 32.0748 40.9574 32.0822 41.2382L25.4178 41.4134ZM25.8133 43.151C26.0586 43.6984 26.4099 44.1918 26.847 44.6026L31.4131 39.7451C31.6177 39.9374 31.7822 40.1684 31.897 40.4247L25.8133 43.151ZM26.847 44.6026C27.2841 45.0134 27.7982 45.3336 28.3597 45.5446L30.7049 39.3041C30.9678 39.4029 31.2085 39.5528 31.4131 39.7451L26.847 44.6026ZM28.3597 45.5446C28.9213 45.7556 29.519 45.8533 30.1185 45.832L29.8815 39.1695C30.1622 39.1596 30.442 39.2053 30.7049 39.3041L28.3597 45.5446ZM29.9225 45.8332C31.1184 45.861 32.2772 45.4174 33.1487 44.5981L28.5827 39.7406C28.9865 39.361 29.5234 39.1554 30.0775 39.1683L29.9225 45.8332ZM33.1487 44.5981C34.0203 43.7788 34.5347 42.6497 34.5809 41.4544L27.9191 41.1971C27.9405 40.6433 28.1789 40.1202 28.5827 39.7406L33.1487 44.5981ZM34.5833 41.3258V38.7508H27.9167V41.3258H34.5833ZM31.25 42.0841H33.125V35.4174H31.25V42.0841ZM33.135 42.0841C35.3404 42.0775 37.4537 41.1985 39.0132 39.6389L34.2991 34.9249C33.985 35.239 33.5593 35.4161 33.115 35.4174L33.135 42.0841ZM39.0132 39.6389C40.5727 38.0794 41.4517 35.9662 41.4583 33.7607L34.7917 33.7408C34.7904 34.1851 34.6133 34.6108 34.2991 34.9249L39.0132 39.6389ZM41.4583 33.7295C41.4491 32.2993 41.0757 30.895 40.3731 29.6492L34.5662 32.924C34.7122 33.1829 34.7898 33.4748 34.7917 33.772L41.4583 33.7295ZM40.3731 29.6492C39.6705 28.4034 38.662 27.3572 37.4428 26.6094L33.9572 32.2922C34.2106 32.4476 34.4202 32.665 34.5662 32.924L40.3731 29.6492ZM25.625 27.0841H31.875V20.4174H25.625V27.0841ZM31.875 27.0841C31.654 27.0841 31.442 26.9963 31.2857 26.84L35.9998 22.126C34.9058 21.032 33.4221 20.4174 31.875 20.4174V27.0841ZM31.2857 26.84C31.1295 26.6837 31.0417 26.4718 31.0417 26.2508H37.7083C37.7083 24.7037 37.0937 23.2199 35.9998 22.126L31.2857 26.84ZM31.0417 26.2508C31.0417 26.0297 31.1295 25.8178 31.2857 25.6615L35.9998 30.3756C37.0937 29.2816 37.7083 27.7979 37.7083 26.2508H31.0417ZM31.2857 25.6615C31.442 25.5052 31.654 25.4174 31.875 25.4174V32.0841C33.4221 32.0841 34.9058 31.4695 35.9998 30.3756L31.2857 25.6615ZM31.875 25.4174H25.625V32.0841H31.875V25.4174ZM28.9583 28.7508V23.7508H22.2917V28.7508H28.9583ZM33.125 32.9174H25.625V39.5841H33.125V32.9174ZM28.9583 36.2508V31.2508H22.2917V36.2508H28.9583ZM25.625 34.5841H33.125V27.9174H25.625V34.5841ZM33.125 34.5841C32.904 34.5841 32.692 34.4963 32.5357 34.34L37.2498 29.626C36.1558 28.532 34.6721 27.9174 33.125 27.9174V34.5841ZM32.5357 34.34C32.3795 34.1837 32.2917 33.9718 32.2917 33.7508H38.9583C38.9583 32.2037 38.3437 30.7199 37.2498 29.626L32.5357 34.34ZM32.2917 33.7508C32.2917 33.5297 32.3795 33.3178 32.5357 33.1615L37.2498 37.8756C38.3437 36.7816 38.9583 35.2979 38.9583 33.7508H32.2917ZM32.5357 33.1615C32.692 33.0052 32.904 32.9174 33.125 32.9174V39.5841C34.6721 39.5841 36.1558 38.9695 37.2498 37.8756L32.5357 33.1615Z" fill="$fill-second" mask="url(#path-3-inside-2_922_17174)" class="svg-fill--second">
                            </path>
                        </svg>
                        <p class="brand-big">Cryptocurrencies</p>
                        <p class="brand-small">Trade popular cryptocurrency, including BTC, ETH with competitive conditions</p>
                    </a>
                </div>
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <path d="M5.625 12.8504C13.3247 9.5138 21.6092 7.73582 30 7.61914C38.3908 7.73582 46.6753 9.5138 54.375 12.8504" stroke="$stroke-second" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--second"></path>
                            <path d="M13.0986 18.3483C11.7611 17.7696 10.527 16.9767 9.44482 16.0008C14.7198 12.967 24.4823 11.9258 24.4823 11.9258L29.9998 52.3833L35.5173 11.9283C35.5173 11.9283 45.2798 12.9683 50.5548 16.002C49.4726 16.978 48.2385 17.7709 46.9011 18.3495" stroke="$stroke-second" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--second"></path>
                            <path d="M24.4824 11.9258L29.9999 16.7883L35.5174 11.9258" stroke="$stroke-second" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--second"></path>
                        </svg>
                        <p class="brand-big">Shares</p>
                        <p class="brand-small">Trade hundreds of public companies with us and take advantage of market opportunities</p>
                    </a>
                </div>
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <mask id="path-1-inside-1_922_7368" fill="$fill-second">
                                <path d="M18.75 27.5H41.5C42.25 27.5 42.75 26.75 42.5 26L40 11C40 10.5 39.25 10 38.75 10H21.25C20.75 10 20 10.5 20 11L17.5 26V26.25C17.5 27 18 27.5 18.75 27.5ZM22.25 12.5H37.75L39.75 25H20.25L22.25 12.5ZM55 33.5C55 33 54.5 32.5 53.75 32.5H36.25C35.75 32.5 35 33 35 33.5L32.5 48.5V48.75C32.5 49.5 33 50 33.75 50H56.5C57.25 50 57.75 49.25 57.5 48.5L55 33.5ZM35.25 47.5L37.25 35H52.75L54.75 47.5H35.25ZM23.75 32.5H6.25C5.75 32.5 5 33 5 33.5L2.5 48.5V48.75C2.5 49.5 3 50 3.75 50H26.5C27.25 50 27.75 49.25 27.5 48.5L25 33.5C25 33 24.25 32.5 23.75 32.5ZM5.25 47.5L7.25 35H22.75L24.75 47.5H5.25Z" class="svg-stroke--second"></path>
                            </mask>
                            <path d="M18.75 27.5H41.5C42.25 27.5 42.75 26.75 42.5 26L40 11C40 10.5 39.25 10 38.75 10H21.25C20.75 10 20 10.5 20 11L17.5 26V26.25C17.5 27 18 27.5 18.75 27.5ZM22.25 12.5H37.75L39.75 25H20.25L22.25 12.5ZM55 33.5C55 33 54.5 32.5 53.75 32.5H36.25C35.75 32.5 35 33 35 33.5L32.5 48.5V48.75C32.5 49.5 33 50 33.75 50H56.5C57.25 50 57.75 49.25 57.5 48.5L55 33.5ZM35.25 47.5L37.25 35H52.75L54.75 47.5H35.25ZM23.75 32.5H6.25C5.75 32.5 5 33 5 33.5L2.5 48.5V48.75C2.5 49.5 3 50 3.75 50H26.5C27.25 50 27.75 49.25 27.5 48.5L25 33.5C25 33 24.25 32.5 23.75 32.5ZM5.25 47.5L7.25 35H22.75L24.75 47.5H5.25Z" fill="$fill-second" class="svg-fill--second"></path>
                            <path d="M42.5 26L39.212 26.548L39.255 26.806L39.3377 27.0541L42.5 26ZM40 11H36.6667V11.2759L36.712 11.548L40 11ZM20 11L23.288 11.548L23.3333 11.2759V11H20ZM17.5 26L14.212 25.452L14.1667 25.7241V26H17.5ZM22.25 12.5V9.16667H19.4076L18.9585 11.9734L22.25 12.5ZM37.75 12.5L41.0415 11.9734L40.5924 9.16667H37.75V12.5ZM39.75 25V28.3333H43.6591L43.0415 24.4734L39.75 25ZM20.25 25L16.9585 24.4734L16.3409 28.3333H20.25V25ZM55 33.5H51.6667V33.7759L51.712 34.048L55 33.5ZM35 33.5L38.288 34.048L38.3333 33.7759V33.5H35ZM32.5 48.5L29.212 47.952L29.1667 48.2241V48.5H32.5ZM57.5 48.5L54.212 49.048L54.255 49.306L54.3377 49.5541L57.5 48.5ZM35.25 47.5L31.9585 46.9734L31.3409 50.8333H35.25V47.5ZM37.25 35V31.6667H34.4076L33.9585 34.4734L37.25 35ZM52.75 35L56.0415 34.4734L55.5924 31.6667H52.75V35ZM54.75 47.5V50.8333H58.6591L58.0415 46.9734L54.75 47.5ZM5 33.5L8.28798 34.048L8.33333 33.7759V33.5H5ZM2.5 48.5L-0.78798 47.952L-0.833333 48.2241V48.5H2.5ZM27.5 48.5L24.212 49.048L24.255 49.306L24.3377 49.5541L27.5 48.5ZM25 33.5H21.6667V33.7759L21.712 34.048L25 33.5ZM5.25 47.5L1.95853 46.9734L1.34094 50.8333H5.25V47.5ZM7.25 35V31.6667H4.4076L3.95853 34.4734L7.25 35ZM22.75 35L26.0415 34.4734L25.5924 31.6667H22.75V35ZM24.75 47.5V50.8333H28.6591L28.0415 46.9734L24.75 47.5ZM18.75 30.8333H41.5V24.1667H18.75V30.8333ZM41.5 30.8333C44.7991 30.8333 46.5428 27.5876 45.6623 24.9459L39.3377 27.0541C38.9572 25.9124 39.7009 24.1667 41.5 24.1667V30.8333ZM45.788 25.452L43.288 10.452L36.712 11.548L39.212 26.548L45.788 25.452ZM43.3333 11C43.3333 9.16122 42.0974 8.047 41.5625 7.64583C40.9332 7.17385 39.9344 6.66667 38.75 6.66667V13.3333C38.3537 13.3333 38.0772 13.2428 37.9481 13.1926C37.8013 13.1355 37.6762 13.0644 37.5625 12.9792C37.4558 12.8992 37.2769 12.745 37.1015 12.4818C36.9301 12.2248 36.6667 11.7144 36.6667 11H43.3333ZM38.75 6.66667H21.25V13.3333H38.75V6.66667ZM21.25 6.66667C20.0656 6.66667 19.0668 7.17385 18.4375 7.64583C17.9026 8.047 16.6667 9.16122 16.6667 11H23.3333C23.3333 11.7144 23.0699 12.2248 22.8985 12.4818C22.7231 12.745 22.5442 12.8992 22.4375 12.9792C22.3238 13.0644 22.1987 13.1355 22.0519 13.1926C21.9228 13.2428 21.6463 13.3333 21.25 13.3333V6.66667ZM16.712 10.452L14.212 25.452L20.788 26.548L23.288 11.548L16.712 10.452ZM14.1667 26V26.25H20.8333V26H14.1667ZM14.1667 26.25C14.1667 27.3825 14.5587 28.5853 15.4867 29.5133C16.4147 30.4413 17.6175 30.8333 18.75 30.8333V24.1667C19.1325 24.1667 19.7103 24.3087 20.2008 24.7992C20.6913 25.2897 20.8333 25.8675 20.8333 26.25H14.1667ZM22.25 15.8333H37.75V9.16667H22.25V15.8333ZM34.4585 13.0266L36.4585 25.5266L43.0415 24.4734L41.0415 11.9734L34.4585 13.0266ZM39.75 21.6667H20.25V28.3333H39.75V21.6667ZM23.5415 25.5266L25.5415 13.0266L18.9585 11.9734L16.9585 24.4734L23.5415 25.5266ZM58.3333 33.5C58.3333 30.6955 55.8404 29.1667 53.75 29.1667V35.8333C53.1596 35.8333 51.6667 35.3045 51.6667 33.5H58.3333ZM53.75 29.1667H36.25V35.8333H53.75V29.1667ZM36.25 29.1667C35.0656 29.1667 34.0668 29.6738 33.4375 30.1458C32.9026 30.547 31.6667 31.6612 31.6667 33.5H38.3333C38.3333 34.2144 38.0699 34.7248 37.8985 34.9818C37.7231 35.245 37.5442 35.3992 37.4375 35.4792C37.3238 35.5644 37.1987 35.6355 37.0519 35.6926C36.9228 35.7428 36.6463 35.8333 36.25 35.8333V29.1667ZM31.712 32.952L29.212 47.952L35.788 49.048L38.288 34.048L31.712 32.952ZM29.1667 48.5V48.75H35.8333V48.5H29.1667ZM29.1667 48.75C29.1667 49.8825 29.5587 51.0853 30.4867 52.0133C31.4147 52.9413 32.6175 53.3333 33.75 53.3333V46.6667C34.1325 46.6667 34.7103 46.8087 35.2008 47.2992C35.6913 47.7897 35.8333 48.3675 35.8333 48.75H29.1667ZM33.75 53.3333H56.5V46.6667H33.75V53.3333ZM56.5 53.3333C59.7991 53.3333 61.5428 50.0876 60.6623 47.4459L54.3377 49.5541C53.9572 48.4124 54.7009 46.6667 56.5 46.6667V53.3333ZM60.788 47.952L58.288 32.952L51.712 34.048L54.212 49.048L60.788 47.952ZM38.5415 48.0266L40.5415 35.5266L33.9585 34.4734L31.9585 46.9734L38.5415 48.0266ZM37.25 38.3333H52.75V31.6667H37.25V38.3333ZM49.4585 35.5266L51.4585 48.0266L58.0415 46.9734L56.0415 34.4734L49.4585 35.5266ZM54.75 44.1667H35.25V50.8333H54.75V44.1667ZM23.75 29.1667H6.25V35.8333H23.75V29.1667ZM6.25 29.1667C5.06561 29.1667 4.06682 29.6738 3.4375 30.1458C2.90261 30.547 1.66667 31.6612 1.66667 33.5H8.33333C8.33333 34.2144 8.06986 34.7248 7.8985 34.9818C7.72306 35.245 7.54418 35.3992 7.4375 35.4792C7.32382 35.5644 7.19866 35.6355 7.0519 35.6926C6.92281 35.7428 6.64632 35.8333 6.25 35.8333V29.1667ZM1.71202 32.952L-0.78798 47.952L5.78798 49.048L8.28798 34.048L1.71202 32.952ZM-0.833333 48.5V48.75H5.83333V48.5H-0.833333ZM-0.833333 48.75C-0.833333 49.8825 -0.441287 51.0853 0.486727 52.0133C1.41474 52.9413 2.61751 53.3333 3.75 53.3333V46.6667C4.13249 46.6667 4.71026 46.8087 5.20077 47.2992C5.69129 47.7897 5.83333 48.3675 5.83333 48.75H-0.833333ZM3.75 53.3333H26.5V46.6667H3.75V53.3333ZM26.5 53.3333C29.7991 53.3333 31.5428 50.0876 30.6623 47.4459L24.3377 49.5541C23.9572 48.4124 24.7009 46.6667 26.5 46.6667V53.3333ZM30.788 47.952L28.288 32.952L21.712 34.048L24.212 49.048L30.788 47.952ZM28.3333 33.5C28.3333 31.6612 27.0974 30.547 26.5625 30.1458C25.9332 29.6738 24.9344 29.1667 23.75 29.1667V35.8333C23.3537 35.8333 23.0772 35.7428 22.9481 35.6926C22.8013 35.6355 22.6762 35.5644 22.5625 35.4792C22.4558 35.3992 22.2769 35.245 22.1015 34.9818C21.9301 34.7248 21.6667 34.2144 21.6667 33.5H28.3333ZM8.54147 48.0266L10.5415 35.5266L3.95853 34.4734L1.95853 46.9734L8.54147 48.0266ZM7.25 38.3333H22.75V31.6667H7.25V38.3333ZM19.4585 35.5266L21.4585 48.0266L28.0415 46.9734L26.0415 34.4734L19.4585 35.5266ZM24.75 44.1667H5.25V50.8333H24.75V44.1667Z" fill="$fill-second" mask="url(#path-1-inside-1_922_7368)" class="svg-fill--second">
                            </path>
                        </svg>
                        <p class="brand-big">Metals</p>
                        <p class="brand-small">Discover fresh trading opportunities by trading Contracts for Difference (CFDs) on Spot Metals.</p>
                    </a>
                </div>
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <path d="M38.1914 2.81055L36.5555 5.30301C41.0299 8.21453 44.4861 12.2199 47.9084 19.7379L49.8804 16.8309C49.2763 14.7914 48.6146 12.6285 48.0054 10.8132C47.3495 8.85824 46.6533 7.19605 46.4696 6.92324C46.315 6.69355 45.2101 5.81559 43.595 5.0084C42.1554 4.28887 40.2819 3.52539 38.1915 2.81066L38.1914 2.81055ZM39.1676 10.0211L32.7855 15.0595C34.0466 15.7831 34.9535 17.0612 35.1661 18.5549L41.9044 13.2351C41.0229 12.0059 40.1187 10.9517 39.1676 10.0211ZM30.4102 16.5341C28.909 16.5341 27.7148 17.7283 27.7148 19.2295C27.7148 20.7305 28.909 21.9248 30.4102 21.9248C31.9113 21.9248 33.1055 20.7305 33.1055 19.2295C33.1055 17.7283 31.9113 16.5341 30.4102 16.5341ZM25.7998 20.5743L10.2527 32.8484C11.64 33.3957 12.6441 34.7249 12.7107 36.2827L28.6523 23.6972C27.2841 23.1541 26.2188 21.9989 25.7998 20.5743ZM46.2305 21.0955V45.7056H48.3398V22.8592L47.5099 24.0827L46.7537 22.2992C46.5826 21.8965 46.4082 21.4953 46.2305 21.0955ZM35.3746 21.1592L33.5211 22.594L33.9656 24.7052L32.2634 23.5676L30.5044 24.9295L33.8789 27.1845L25.5229 31.032L26.0877 28.3487L23.5124 30.3426L20.6584 43.8986L20.6068 43.9214L20.6387 43.9929L18.3043 55.0806H16.4648V57.19H42.4805V54.912L35.3746 21.1592ZM34.8793 29.0459L36.2879 35.7359L27.0234 32.6635L34.8793 29.0459ZM24.8625 34.169L34.9913 37.5283L23.0367 42.8413L24.8625 34.169ZM8.84766 34.6901C7.86445 34.6901 7.08984 35.4646 7.08984 36.4479C7.08984 37.4311 7.86445 38.2057 8.84766 38.2057C9.83086 38.2057 10.6055 37.4311 10.6055 36.4479C10.6055 35.4646 9.83086 34.6901 8.84766 34.6901ZM36.9662 38.9589L38.7185 47.2825L25.599 44.0111L36.9662 38.9589ZM11.3228 39.4103C10.7843 39.8616 10.1228 40.1698 9.39855 40.2748L11.8907 45.7057H14.2114L11.3228 39.4103ZM6.37371 39.4113L3.48387 45.7057H5.80512L8.2984 40.275C7.57406 40.1704 6.9123 39.8624 6.37371 39.4113ZM22.4957 45.4113L36.1809 48.8235L20.5832 54.4957L22.4957 45.4113ZM3.33984 47.8149V55.0805H14.3555V47.8149H3.33984ZM44.5898 47.8149V49.6899H49.9805V47.8149H44.5898ZM39.2784 49.9418L40.3603 55.0805H25.147L39.2784 49.9418ZM44.5898 51.7993V55.0805H49.9805V51.7993H44.5898ZM52.0898 55.0805V57.1899H56.6602V55.0805H52.0898Z" fill="$fill-second" class="svg-fill--second"></path>
                        </svg>
                        <p class="brand-big">Energy</p>
                        <p class="brand-small">Invest in some of the most widely traded physical energy commodities, such as Brent Crude.</p>
                    </a>
                </div>
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <path d="M31.8914 8.38281H28.1089C26.5025 8.38281 25.2002 9.6851 25.2002 11.2916V48.7066C25.2002 50.313 26.5025 51.6153 28.1089 51.6153H31.8914C33.4979 51.6153 34.8002 50.313 34.8002 48.7066V11.2916C34.8002 9.6851 33.4979 8.38281 31.8914 8.38281Z" stroke="$fill-second" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--second"></path>
                            <path d="M48.9676 32.5605H45.1851C43.5787 32.5605 42.2764 33.8628 42.2764 35.4693V48.7068C42.2764 50.3133 43.5787 51.6155 45.1851 51.6155H48.9676C50.5741 51.6155 51.8764 50.3133 51.8764 48.7068V35.4693C51.8764 33.8628 50.5741 32.5605 48.9676 32.5605Z" stroke="$fill-second" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--second"></path>
                            <path d="M14.8162 20.7148H11.0337C9.42729 20.7148 8.125 22.0171 8.125 23.6236V48.7073C8.125 50.3138 9.42729 51.6161 11.0337 51.6161H14.8162C16.4227 51.6161 17.725 50.3138 17.725 48.7073V23.6236C17.725 22.0171 16.4227 20.7148 14.8162 20.7148Z" stroke="$fill-second" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="svg-stroke--second"></path>
                        </svg>
                        <p class="brand-big">Indices</p>
                        <p class="brand-small">Engage in Contracts for Difference (CFD) trading on well-known indices from various regions.</p>
                    </a>
                </div>
                <div class="brand-col">
                    <a href="<?=BASE_URL?>" class="market-go">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewbox="0 0 60 60" fill="none">
                            <path d="M15.6601 50.481C25.9001 57.651 37.1651 50.2785 44.3351 40.0385C51.5051 29.801 54.5776 16.6935 44.3401 9.52345C34.1001 2.35345 22.8351 9.72345 15.6651 19.9635C8.49506 30.2035 5.42006 43.311 15.6601 50.481Z" stroke="$stroke-second" stroke-width="4" class="svg-stroke--second"></path>
                            <path d="M41.4723 13.6191C37.9898 14.2341 28.1573 19.5566 27.9523 28.5691C27.7448 37.5791 20.9848 45.0541 18.5273 46.3841C23.0348 46.4891 31.8423 40.4466 32.0473 31.4341C32.2548 22.4241 39.0123 14.9491 41.4723 13.6191Z" fill="$fill-second" class="svg-fill--second"></path>
                        </svg>
                        <p class="brand-big">Commodities</p>
                        <p class="brand-small">Trade a variety of popular commodities, including agricultural products and natural resources, under competitive conditions.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- end unlimited -->


    <!-- start smartphone -->
    <section class="smartphone" id="home_smartphone_section">
        <div class="smartphone-picture">
            <picture id="mobile-trading">
                <source media="(max-width: 768px)" srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading768.png">
                <!-- <source media="(max-width: 992px)" srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading992.jpg">
                <source media="(max-width: 1024px)" srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading1024.jpg">
                <source media="(max-width: 1440px)" srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading1440.jpg">
                <source media="(max-width: 1600px)" srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading1600.jpg">
                <source media="(max-width: 1920px)" srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading1920.jpg"> -->
                <img srcset="wp-content/themes/fxhelios/assets/img/home/mobile_trading3200.png" alt="platform">
            </picture>
        </div>
        <div class="smartphone-all">
            <div class="smartphone-right">
                <h3 class="smartphone-title">mobile Trading</h3>
                <p class="smartphone-subtitle">Our platform works in any browser, regardless of what device it is running from. Experience ultra-low latency, superior order execution, and deep liquidity when trading CFDs with our advanced trading infrastructure.</p>

            </div>
            <div class="smartphone-left">
                <div class="smartphone-row">
                    <p class="smartphone-decs">trade global markets</p>
                    <div class="smartphone-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                            <path d="M34.7504 25.1721C35.3303 23.5094 35.6261 21.761 35.6254 20.0002C35.6271 18.2328 35.3259 16.4783 34.7348 14.8127V14.7502C33.6526 11.7125 31.6569 9.08408 29.0217 7.22548C26.3865 5.36688 23.2408 4.36914 20.0161 4.36914C16.7914 4.36914 13.6456 5.36688 11.0104 7.22548C8.37519 9.08408 6.37958 11.7125 5.29732 14.7502C5.29057 14.7759 5.28535 14.802 5.28169 14.8283C4.0936 18.1792 4.0936 21.8368 5.28169 25.1877C5.28169 25.2189 5.29732 25.2346 5.29732 25.2502C6.37796 28.2884 8.37218 30.9179 11.0064 32.7779C13.6406 34.6379 16.7858 35.6373 20.0106 35.6391C23.2353 35.6408 26.3815 34.6447 29.0177 32.7875C31.6539 30.9303 33.651 28.3029 34.7348 25.2658C34.7331 25.2338 34.7384 25.2018 34.7504 25.1721ZM20.0004 33.7502C17.7504 31.6408 16.0786 28.7971 15.1723 25.6252H24.8286C23.9223 28.7971 22.2504 31.6408 20.0004 33.7502ZM14.8442 24.3752C14.2194 21.492 14.2194 18.5084 14.8442 15.6252H25.1567C25.7815 18.5084 25.7815 21.492 25.1567 24.3752H14.8442ZM5.62545 20.0002C5.61997 18.5145 5.85207 17.0376 6.31295 15.6252H13.5629C12.9796 18.5127 12.9796 21.4877 13.5629 24.3752H6.31295C5.85207 22.9628 5.61997 21.4858 5.62545 20.0002ZM20.0004 6.25019C22.2504 8.35956 23.9223 11.2033 24.8286 14.3752H15.1723C16.0786 11.2033 17.7504 8.35956 20.0004 6.25019ZM26.4379 15.6252H33.6879C34.6045 18.4698 34.6045 21.5305 33.6879 24.3752H26.4379C27.0213 21.4877 27.0213 18.5127 26.4379 15.6252ZM33.2348 14.3752H26.1567C25.3075 11.0894 23.604 8.08671 21.2192 5.67206C23.8226 5.89804 26.3156 6.82712 28.432 8.36002C30.5483 9.89293 32.2084 11.972 33.2348 14.3752ZM18.7973 5.67206C16.4026 8.0817 14.693 11.0857 13.8442 14.3752H6.76607C7.79373 11.9698 9.45621 9.88927 11.5755 8.3562C13.6948 6.82314 16.1912 5.89532 18.7973 5.67206ZM6.76607 25.6252H13.8442C14.7348 28.9846 16.4379 32.0002 18.7973 34.3283C16.1912 34.1051 13.6948 33.1772 11.5755 31.6442C9.45621 30.1111 7.79373 28.0305 6.76607 25.6252ZM21.2192 34.3283C23.5629 32.0002 25.2661 28.9846 26.1567 25.6252H33.2348C32.2084 28.0283 30.5483 30.1075 28.432 31.6404C26.3156 33.1733 23.8226 34.1023 21.2192 34.3283Z" fill="$fill-prime" class="svg-fill--prime"></path>
                        </svg>
                    </div>
                </div>
                <div class="smartphone-row" style="margin-left:4px;">
                    <p class="smartphone-decs">manage your trading accounts</p>
                    <div class="smartphone-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
                            <path d="M17.1429 10.2857H10.2857C9.3764 10.2857 8.50433 10.6469 7.86135 11.2899C7.21837 11.9329 6.85714 12.805 6.85714 13.7143V18.2857H9.14286V13.7143C9.14286 13.4112 9.26327 13.1205 9.47759 12.9062C9.69192 12.6918 9.98261 12.5714 10.2857 12.5714H17.1429C17.446 12.5714 17.7367 12.6918 17.951 12.9062C18.1653 13.1205 18.2857 13.4112 18.2857 13.7143V14.8571H20.5714V13.7143C20.5714 12.805 20.2102 11.9329 19.5672 11.2899C18.9242 10.6469 18.0522 10.2857 17.1429 10.2857ZM9.14286 4.57143C9.14286 5.47557 9.41097 6.35941 9.91328 7.11118C10.4156 7.86295 11.1296 8.44888 11.9649 8.79488C12.8002 9.14088 13.7194 9.23141 14.6061 9.05502C15.4929 8.87863 16.3074 8.44324 16.9468 7.80392C17.5861 7.16459 18.0215 6.35004 18.1979 5.46327C18.3743 4.5765 18.2837 3.65734 17.9377 2.82202C17.5917 1.9867 17.0058 1.27274 16.254 0.770425C15.5023 0.26811 14.6184 0 13.7143 0C12.5019 0 11.3391 0.481631 10.4818 1.33894C9.62449 2.19625 9.14286 3.35901 9.14286 4.57143ZM16 4.57143C16 5.0235 15.8659 5.46542 15.6148 5.8413C15.3636 6.21719 15.0067 6.51015 14.589 6.68315C14.1713 6.85615 13.7118 6.90142 13.2684 6.81322C12.825 6.72503 12.4177 6.50734 12.098 6.18767C11.7784 5.86801 11.5607 5.46073 11.4725 5.01735C11.3843 4.57396 11.4296 4.11438 11.6026 3.69672C11.7756 3.27906 12.0685 2.92208 12.4444 2.67093C12.8203 2.41977 13.2622 2.28571 13.7143 2.28571C14.3205 2.28571 14.9019 2.52653 15.3305 2.95518C15.7592 3.38384 16 3.96522 16 4.57143ZM22.8571 28.5714H16C15.394 28.5708 14.8129 28.3298 14.3844 27.9013C13.9559 27.4728 13.7149 26.8917 13.7143 26.2857V19.4286C13.7149 18.8225 13.9559 18.2415 14.3844 17.813C14.8129 17.3845 15.394 17.1435 16 17.1429H22.8571C23.4632 17.1435 24.0442 17.3845 24.4727 17.813C24.9012 18.2415 25.1423 18.8225 25.1429 19.4286V26.2857C25.1423 26.8917 24.9012 27.4728 24.4727 27.9013C24.0442 28.3298 23.4632 28.5708 22.8571 28.5714ZM16 19.4286V26.2857H22.8571V19.4286H16ZM6.85714 32H2.28571C1.67969 31.9994 1.09866 31.7584 0.670139 31.3299C0.241615 30.9013 0.000605116 30.3203 0 29.7143V2.28571C0.000605116 1.67969 0.241615 1.09866 0.670139 0.670139C1.09866 0.241615 1.67969 0.000605116 2.28571 0H6.85714V2.28571H2.28571V29.7143H6.85714V32ZM29.7143 32H25.1429V29.7143H29.7143V2.28571H25.1429V0H29.7143C30.3203 0.000605116 30.9013 0.241615 31.3299 0.670139C31.7584 1.09866 31.9994 1.67969 32 2.28571V29.7143C31.9994 30.3203 31.7584 30.9013 31.3299 31.3299C30.9013 31.7584 30.3203 31.9994 29.7143 32Z" fill="$fill-prime" class="svg-fill--prime"></path>
                        </svg>
                    </div>
                </div>
                <div class="smartphone-row">
                    <p class="smartphone-decs">choose from multiple payment methods</p>
                    <div class="smartphone-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                            <path d="M3.33301 12.7083C3.33301 11.327 3.88174 10.0022 4.85849 9.02549C5.83525 8.04873 7.16001 7.5 8.54134 7.5H31.458C32.8393 7.5 34.1641 8.04873 35.1409 9.02549C36.1176 10.0022 36.6663 11.327 36.6663 12.7083V27.2917C36.6663 28.673 36.1176 29.9978 35.1409 30.9745C34.1641 31.9513 32.8393 32.5 31.458 32.5H8.54134C7.16001 32.5 5.83525 31.9513 4.85849 30.9745C3.88174 29.9978 3.33301 28.673 3.33301 27.2917V12.7083ZM8.54134 9.58333C7.71254 9.58333 6.91768 9.91257 6.33163 10.4986C5.74558 11.0847 5.41634 11.8795 5.41634 12.7083V15.4167H34.583V12.7083C34.583 11.8795 34.2538 11.0847 33.6677 10.4986C33.0817 9.91257 32.2868 9.58333 31.458 9.58333H8.54134ZM5.41634 27.2917C5.41634 28.1205 5.74558 28.9153 6.33163 29.5014C6.91768 30.0874 7.71254 30.4167 8.54134 30.4167H31.458C32.2868 30.4167 33.0817 30.0874 33.6677 29.5014C34.2538 28.9153 34.583 28.1205 34.583 27.2917V17.5H5.41634V27.2917ZM26.0413 24.5833C25.7651 24.5833 25.5001 24.6931 25.3048 24.8884C25.1094 25.0838 24.9997 25.3487 24.9997 25.625C24.9997 25.9013 25.1094 26.1662 25.3048 26.3616C25.5001 26.5569 25.7651 26.6667 26.0413 26.6667H30.6247C30.9009 26.6667 31.1659 26.5569 31.3612 26.3616C31.5566 26.1662 31.6663 25.9013 31.6663 25.625C31.6663 25.3487 31.5566 25.0838 31.3612 24.8884C31.1659 24.6931 30.9009 24.5833 30.6247 24.5833H26.0413Z" fill="$fill-prime" class="svg-fill--prime"></path>
                        </svg>
                    </div>
                </div>
                <div class="smartphone-row">
                    <p class="smartphone-decs">stay informed of current economic events</p>
                    <div class="smartphone-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                            <path d="M25.125 30.9375C24.625 30.9375 24.25 30.5312 24.25 30.0312V25.5938C24.25 25.0938 24.625 24.7188 25.125 24.7188H29.5625C30.0625 24.7188 30.4688 25.0938 30.4688 25.5938V30.0312C30.4688 30.5312 30.0625 30.9375 29.5625 30.9375H25.125ZM29.5625 25.5938H25.125V30.0312H29.5625V25.5938ZM34 7C35.0938 7 36 7.90625 36 9V34C36 35.0938 35.0938 36 34 36H6C4.90625 36 4 35.0938 4 34V9C4 7.90625 4.90625 7 6 7H14V5C14 4.4375 14.4375 4 15 4C15.5625 4 16 4.4375 16 5V7H24V5C24 4.4375 24.4375 4 25 4C25.5625 4 26 4.4375 26 5V7H34ZM6 34H34V9H26V10C26 10.5625 25.5625 11 25 11C24.4375 11 24 10.5625 24 10V9H16V10C16 10.5625 15.5625 11 15 11C14.4375 11 14 10.5625 14 10V9H6V34Z" fill="$fill-prime" class="svg-fill--prime"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="smartphone-btn">
            <a href="<?=BASE_URL?>" class="register-btn" data-link="reg">Register<span class="btn_triangle"></span></a>
        </div>
    </section>
    <!-- end smartphone -->


    <!-- start account -->
    <section class="account">
        <div class="container-main">
            <div class="account-text">
                <h3 class="account-title">Benefits for everyone</h3>
                <p class="account-subtitle">Select your ideal trading account from our range of options with excellent trading conditions for all types of traders.</p>
            </div>
            <div class="brand-row">
                <div class="brand-col">
                    <p class="account-type Bronze">Bronze</p>
                    <p class="account-min">required deposit</p>
                    <p class="account-value">$250</p>
                    <div class="account-details">
                        <p class="account-desc">This is an excellent trading account that caters to all types of traders, offering floating FX spreads starting from 1.8 pips and the ability to trade micro lots.</p>
                    </div>
                    <div class="account-block">
                        <div class="account-btn">
                            <a href="<?=BASE_URL?>" class="btn-common account-reg" data-link="reg">Open Account</a>
                        </div>
                        <p class="account-sm">*read more about</p>
                        <a href="<?=BASE_URL?>" class="account-link">account</a>
                    </div>
                </div>
                <div class="brand-col">
                    <p class="account-type Silver">Silver</p>
                    <p class="account-min">required deposit</p>
                    <p class="account-value">$2,500</p>
                    <div class="account-details">
                        <p class="account-desc">Enjoy low spreads starting from just 1.5 pips on foreign currency trading with our all-inclusive service.</p>
                    </div>
                    <div class="account-block">
                        <div class="account-btn">
                            <a href="<?=BASE_URL?>" class="btn-common account-reg" data-link="reg">Open Account</a>
                        </div>
                        <p class="account-sm">*read more about</p>
                        <a href="<?=BASE_URL?>" class="account-link">account</a>
                    </div>
                </div>
                <div class="brand-col">
                    <p class="account-type Gold">Gold</p>
                    <p class="account-min">required deposit</p>
                    <p class="account-value">$7,500</p>
                    <div class="account-details">
                        <p class="account-desc">Trade with one of the best spreads in the market. Commissions start from 1.5 USD.</p>
                    </div>
                    <div class="account-block">
                        <div class="account-btn">
                            <a href="<?=BASE_URL?>" class="btn-common account-reg" data-link="reg">Open Account</a>
                        </div>
                        <p class="account-sm">*read more about</p>
                        <a href="<?=BASE_URL?>" class="account-link">account</a>
                    </div>
                </div>
                <div class="brand-col">
                    <p class="account-type Platinum">Platinum</p>
                    <p class="account-min">required deposit</p>
                    <p class="account-value">$25,000</p>
                    <div class="account-details">
                        <p class="account-desc">For traders and investors who truly want to maximize their efforts and returns. Fees start from 1 USD. Experience the thrill of the new AI trading Bot Elite</p>
                    </div>
                    <div class="account-block">
                        <div class="account-btn">
                            <a href="<?=BASE_URL?>" class="btn-common account-reg" data-link="reg">Open Account</a>
                        </div>
                        <p class="account-sm">*read more about</p>
                        <a href="<?=BASE_URL?>" class="account-link">account</a>
                    </div>
                </div>
                <div class="brand-col">
                    <p class="account-type Diamond">Diamond</p>
                    <p class="account-min">required deposit</p>
                    <p class="account-value">$50,000</p>
                    <div class="account-details">
                        <p class="account-desc">The perfect account to accompany you on your journey through the financial markets. Fees start from 0.25 USD. Experience the thrill of the new AI trading Bot Elite</p>
                    </div>
                    <div class="account-block">
                        <div class="account-btn">
                            <a href="<?=BASE_URL?>" class="btn-common account-reg" data-link="reg">Open Account</a>
                        </div>
                        <p class="account-sm">*read more about</p>
                        <a href="<?=BASE_URL?>" class="account-link">account</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end account -->

    <!-- start enjoy -->
    <section class="enjoy">
        <div class="container-main">
            <div class="enjoy-block">
                <h3 class="enjoy-title">Enjoy pro trading</h3>
                <p class="enjoy-subtitle">Experience the global markets at your fingertips by trading CFDs on a diverse range of instruments, like a professional trader</p>
            </div>
            <div class="enjoy-button">
                <a href="<?=BASE_URL?>" class="register-btn" data-link="reg">Register<span class="btn_triangle"></span></a>
            </div>
        </div>
    </section> <!-- end enjoy -->


</main>