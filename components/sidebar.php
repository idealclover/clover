<?php if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
} ?>
<?php
$info = array(
    array(
        "id" => "zhihu",
        "name" => "知乎",
        "desc" => "Zhihu：@cuicuijiang",
        "href" => "https://www.zhihu.com/people/cuicuijiang",
        "color" => "rgb(0, 117, 210)",
        "icon" => '<svg t="1616307689361" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="1770" width="20" height="20"><path d="M512 73.28A438.72 438.72 0 1 0 950.72 512 438.72 438.72 0 0 0 512 73.28z m-98.56 458.88l-16.8 66.88 23.68-20.8s53.92 61.28 64 76.48 1.44 68.96 1.44 68.96l-92.48-113.12s-29.12 101.12-68.48 124.16a97.6 97.6 0 0 1-80 6.56 342.08 342.08 0 0 0 85.44-89.76 382.88 382.88 0 0 0 39.52-119.36h-115.04s8.8-40.48 24.16-41.6 90.88 0 90.88 0l-1.76-124.8-43.2 2.24a96 96 0 0 1-32 48c-24.16 17.44-38.4 10.88-38.4 10.88s42.72-118.24 55.84-141.28 50.4-25.12 50.4-25.12l-23.04 66.72h147.84c17.6 0 18.56 40.64 18.56 40.64h-90.56v122.56s61.28-2.24 81.12 0 19.68 41.6 19.68 41.6z m329.44 160h-91.52l-65.12 46.24-13.6-46.24h-36.96v-368h208z" fill="#0075D2" p-id="1771"></path><path d="M602.88 691.68l54.88-41.44h43.04V364.64h-121.12v285.6h11.2l12 41.44z" fill="#0075D2" p-id="1772"></path></svg>',
        "url" => "https://api.swo.moe/stats/zhihu/cuicuijiang",
        "query" => "data.count"
    ),
    array(
        "id" => "bilibili",
        "name" => "BiliBili",
        "desc" => "Bilibili：@idealclover",
        "href" => "https://space.bilibili.com/5044093",
        "color" => "#fb7299",
        "icon" => '<svg t="1616318385527" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="729" width="20" height="20"><path d="M306.005333 117.632L444.330667 256h135.296l138.368-138.325333a42.666667 42.666667 0 0 1 60.373333 60.373333L700.330667 256H789.333333A149.333333 149.333333 0 0 1 938.666667 405.333333v341.333334a149.333333 149.333333 0 0 1-149.333334 149.333333h-554.666666A149.333333 149.333333 0 0 1 85.333333 746.666667v-341.333334A149.333333 149.333333 0 0 1 234.666667 256h88.96L245.632 177.962667a42.666667 42.666667 0 0 1 60.373333-60.373334zM789.333333 341.333333h-554.666666a64 64 0 0 0-63.701334 57.856L170.666667 405.333333v341.333334a64 64 0 0 0 57.856 63.701333L234.666667 810.666667h554.666666a64 64 0 0 0 63.701334-57.856L853.333333 746.666667v-341.333334A64 64 0 0 0 789.333333 341.333333zM341.333333 469.333333a42.666667 42.666667 0 0 1 42.666667 42.666667v85.333333a42.666667 42.666667 0 0 1-85.333333 0v-85.333333a42.666667 42.666667 0 0 1 42.666666-42.666667z m341.333334 0a42.666667 42.666667 0 0 1 42.666666 42.666667v85.333333a42.666667 42.666667 0 0 1-85.333333 0v-85.333333a42.666667 42.666667 0 0 1 42.666667-42.666667z" p-id="730" fill="#fb7299"></path></svg>',
        "url" => "https://api.swo.moe/stats/bilibili/5044093",
        "query" => "data.count"
    ),
    array(
        "id" => "github",
        "name" => "GitHub",
        "desc" => "GitHub：@idealclover",
        "href" => "https://github.com/idealclover",
        "color" => "rgb(24, 23, 23)",
        "icon" => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#181717" viewBox="0 0 24 24"><title>GitHub</title><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"></path></svg>',
        "url" => "https://api.swo.moe/stats/github/idealclover",
        "query" => "data.count"
    ),
    array(
        "id" => "jike",
        "name" => "即刻 APP",
        "desc" => "即刻：@idealclover",
        "href" => "https://web.okjike.com/u/e2ede1ee-79e6-420b-92fc-9983566db44c",
        "color" => "#f8d44b",
        "icon" => '<img alt="即刻APP @idealclover" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAUCAYAAACNiR0NAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAAIaSURBVDhPpdRNa1NREAbg48qNknvoqnu3+nfERUH8RNxWXLlwq+Ayv6Cu3BVKV4IFV63YxH5oPlptkxK1Nm1VaK8kM74z98zNySUhQS+8EEJ48s6cw3Uueuhw5jK1k5fc9jxVDjxTp3SL2V2IHUf1Kxfpq69NhYz4MzrwRJ2knKP/g2mJVhbaL807GfNfmym0j+xlobZPHbVKCxPBVoIGIdZIIMO+4LPks2c3ERPgeJ7l6RPzq8pzQMBDK4N4F79DpgO7DwNIfGflJ9MewNBIWim2gzQngWHZ/ONeBJ5iNIAFSDBujAMNsh1F4N2VEzQCGBoZxHWAyPDIdmrRyeloh/fzhgruAAyNDOIafvcpBotYdHL87cEw2ACI8RQTKGD0UcDieDFkyz56qmCP5FCwwzrAAiQYbQs44i4NFi67moV0rOCvP8S333SBJUwYTxMg2sJnxOmO7ApYI134DPPZKjOdKSZPuXLOT96uAgEYQ5vAJBsC2vFHd0n3I3vqfVco7RG/eHfOc8spdzau6WjWyCD6gO+QDJRGdg0Uyxa+uPaMry+lfGOZ+PHrTe5vXxpgUSvFqlkcN0s3R14BPbmEf2/NAsGIEtlTGE3Gs1aKVbI4eTlSw1N+BbBouU/5jsaNFxoptJ6lX/VdfSdSMynLNRg6NYOKjUZA9B7Yuu+l1eTq4CVb84/6dZ/mCx+zo7wREIEUq/gjWsuwv5l6gVFzAq7PAAAAAElFTkSuQmCC"></img>',
        "url" => "https://api.swo.moe/stats/jike/e2ede1ee-79e6-420b-92fc-9983566db44c",
        "query" => "data.count"
    ),
    array(
        "id" => "xiaohongshu",
        "name" => "小红书",
        "href" => "https://www.xiaohongshu.com/user/profile/62150e8a0000000010009794",
        "icon" => '<img alt="" src="' . $this->options->themeUrl . '/assets/imgs/xiaohongshu.svg">',
    ),
    array(
        "id" => "sspai",
        "name" => "少数派",
        "desc" => "少数派：@idealclover",
        "href" => "https://sspai.com/u/idealclover",
        "color" => "#d71a1b",
        "icon" => '<svg t="1616320595237" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="2999" width="20" height="20"><path d="M37.926 512a474.074 474.074 0 1 0 948.148 0 474.074 474.074 0 1 0-948.148 0z" fill="#D7191A" p-id="3000"></path><path d="M714.335 274.584c-135.396 22.186-270.602 45.321-405.808 67.697-43.425 7.206-48.734 13.085-50.062 57.269-0.758 21.428 8.723 31.857 30.34 28.823 26.36-3.792 52.528-8.154 82.87-13.084v300.373c0 18.963 1.706 38.116 27.685 35.082 27.496-3.224 54.234-35.84 54.424-64.095 0.19-53.286 0-106.572 0-160.048V400.877c40.201-6.637 77.558-12.895 119.656-19.721 0 46.648 3.034 88.936-0.569 130.844-6.637 75.852 10.809 143.55 51.769 207.834 15.17 23.704 28.824 35.84 57.647 34.133 40.96-2.654 45.89-9.102 27.686-45.89-18.204-37.167-46.459-73.576-50.82-112.26-8.154-74.904-2.276-151.325-2.276-228.125 24.273-4.362 46.46-8.533 68.836-12.326 31.668-5.5 45.131-25.79 38.494-63.147-5.878-32.806-30.91-20.859-49.872-17.635z" fill="#FFFFFF" p-id="3001"></path></svg>',
        "url" => "https://api.swo.moe/stats/sspai/idealclover",
        "query" => "data.count"
    ),
    array(
        "id" => "netease",
        "name" => "网易云",
        "desc" => "网易云：@idealclover",
        "href" => "https://music.163.com/#/artist?id=52267156",
        "color" => "#c20c0c",
        "icon" => '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" height="20" width="20" viewBox="0 0 1024 1024" style="width: 20px; height: 20px;"><path d="M627.086668 5.114963c28.132297-7.672445 58.822075-7.672445 86.954372 0 33.24726 7.672445 63.937038 23.017334 89.511853 43.477186 10.229926 7.672445 17.902371 15.344889 23.017334 28.132297 7.672445 17.902371 5.114963 38.362223-5.114963 53.707112-7.672445 12.787408-23.017334 23.017334-40.919704 25.574815-12.787408 2.557482-25.574815 0-38.362223-7.672445-5.114963-2.557482-10.229926-10.229926-17.902371-12.787407-17.902371-10.229926-35.804741-20.459852-56.264593-17.902371-15.344889 0-28.132297 7.672445-35.804742 17.902371-10.229926 10.229926-12.787408 23.017334-10.229926 35.804741 7.672445 25.574815 12.787408 53.707112 20.459853 79.281927 51.14963 2.557482 99.741779 15.344889 143.218965 40.919704 40.919704 25.574815 79.281927 58.822075 109.971705 97.184298 25.574815 33.24726 46.034667 71.609483 56.264593 112.529187 12.787408 43.477186 17.902371 89.511853 12.787408 132.989039-2.557482 38.362223-10.229926 74.166964-23.017334 109.971705-33.24726 84.39689-92.069335 161.121336-171.351261 209.713485-56.264593 35.804741-122.759113 58.822075-189.253633 66.49452-46.034667 5.114963-92.069335 5.114963-138.104002-2.557482-94.626816-15.344889-181.581188-61.379556-250.633189-130.431558-66.49452-66.49452-112.529187-153.448891-132.989039-245.518225-7.672445-69.052001-7.672445-138.104002 7.672445-207.156004 17.902371-81.839409 61.379556-161.121336 117.644149-222.500892 48.592149-51.14963 107.414224-89.511853 171.351262-117.64415 7.672445-2.557482 12.787408-5.114963 20.459852-7.672444 15.344889-2.557482 30.689778 0 43.477186 10.229926 17.902371 12.787408 25.574815 33.24726 23.017334 53.707112-2.557482 20.459852-17.902371 38.362223-35.804741 46.034667-63.937038 25.574815-122.759113 69.052001-163.678818 122.759113C205.102218 373.392302 179.527402 432.214377 171.854958 493.593933c-7.672445 61.379556 0 122.759113 20.459852 181.581188 30.689778 84.39689 94.626816 156.006373 173.908743 196.926077 48.592149 25.574815 102.299261 38.362223 156.006373 38.362223 43.477186 0 89.511853-7.672445 130.431558-23.017334 35.804741-12.787408 71.609483-33.24726 99.741779-58.822074 28.132297-23.017334 51.14963-53.707112 66.494519-84.396891 7.672445-15.344889 17.902371-33.24726 20.459853-51.14963 15.344889-51.14963 17.902371-107.414224 2.557481-158.563854-12.787408-43.477186-38.362223-81.839409-71.609482-109.971706-15.344889-12.787408-30.689778-25.574815-48.592149-35.804741-15.344889-7.672445-30.689778-15.344889-48.592149-17.902371 12.787408 46.034667 23.017334 92.069335 35.804741 135.546521 2.557482 10.229926 5.114963 23.017334 5.114963 33.24726 2.557482 46.034667-15.344889 94.626816-46.034667 130.431557-28.132297 33.24726-69.052001 58.822075-112.529187 66.49452-46.034667 10.229926-97.184298 0-138.104002-25.574815-38.362223-25.574815-66.49452-63.937038-81.839409-104.856743-7.672445-23.017334-12.787408-48.592149-12.787407-74.166964-2.557482-56.264593 12.787408-109.971705 43.477185-156.006373 35.804741-53.707112 94.626816-92.069335 158.563855-109.971705-5.114963-17.902371-10.229926-35.804741-12.787408-53.707112-12.787408-38.362223-10.229926-81.839409 7.672445-115.086668 10.229926-20.459852 23.017334-38.362223 40.919704-51.149631C583.609483 25.574815 604.069335 12.787408 627.086668 5.114963m-148.333928 414.312006c-17.902371 17.902371-28.132297 40.919704-33.24726 63.937038-5.114963 20.459852-5.114963 43.477186 0 66.49452 5.114963 23.017334 17.902371 46.034667 38.362223 61.379556 15.344889 10.229926 35.804741 15.344889 56.264594 10.229926 35.804741-5.114963 63.937038-38.362223 63.937038-74.166964-2.557482-7.672445-2.557482-17.902371-5.114963-25.574815-12.787408-48.592149-25.574815-99.741779-38.362223-148.333928-30.689778 7.672445-58.822075 23.017334-81.839409 46.034667z" fill="#E72D2C"></path></svg>',
        "url" => "https://api.swo.moe/stats/neteasemusic/78983390",
        "query" => "data.count"
    ),
    array(
        "id" => "steam",
        "name" => "Steam",
        "desc" => "Steam：@idealclover",
        "href" => "https://steamcommunity.com/id/idealclover",
        "color" => "#1B2838",
        "icon" => '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 233 233" width="20" height="20">
        <defs>
         <linearGradient id="a" x2="50%" x1="50%" y2="100%">
          <stop stop-color="#111D2E" offset="0"/>
          <stop stop-color="#051839" offset=".21248"/>
          <stop stop-color="#0A1B48" offset=".40695"/>
          <stop stop-color="#132E62" offset=".58110"/>
          <stop stop-color="#144B7E" offset=".73760"/>
          <stop stop-color="#136497" offset=".87279"/>
          <stop stop-color="#1387B8" offset="1"/>
         </linearGradient>
        </defs>
        <path fill="url(#a)" d="m4.8911 150.01c14.393 48.01 58.916 82.99 111.61 82.99 64.34 0 116.5-52.16 116.5-116.5 0-64.341-52.16-116.5-116.5-116.5-61.741 0-112.26 48.029-116.25 108.76 7.5391 12.66 10.481 20.49 4.6411 41.25z" Googl="true"/>
        <path fill="#fff" d="m110.5 87.322c0 0.196 0 0.392 0.01 0.576l-28.508 41.412c-4.618-0.21-9.252 0.6-13.646 2.41-1.937 0.79-3.752 1.76-5.455 2.88l-62.599-25.77c0.00049 0-1.4485 23.83 4.588 41.59l44.254 18.26c2.222 9.93 9.034 18.64 19.084 22.83 16.443 6.87 35.402-0.96 42.242-17.41 1.78-4.3 2.61-8.81 2.49-13.31l40.79-29.15c0.33 0.01 0.67 0.02 1 0.02 24.41 0 44.25-19.9 44.25-44.338 0-24.44-19.84-44.322-44.25-44.322-24.4 0-44.25 19.882-44.25 44.322zm-6.84 83.918c-5.294 12.71-19.9 18.74-32.596 13.45-5.857-2.44-10.279-6.91-12.83-12.24l14.405 5.97c9.363 3.9 20.105-0.54 23.997-9.9 3.904-9.37-0.525-20.13-9.883-24.03l-14.891-6.17c5.746-2.18 12.278-2.26 18.381 0.28 6.153 2.56 10.927 7.38 13.457 13.54s2.52 12.96-0.04 19.1m51.09-54.38c-16.25 0-29.48-13.25-29.48-29.538 0-16.275 13.23-29.529 29.48-29.529 16.26 0 29.49 13.254 29.49 29.529 0 16.288-13.23 29.538-29.49 29.538m-22.09-29.583c0-12.253 9.92-22.191 22.14-22.191 12.23 0 22.15 9.938 22.15 22.191 0 12.254-9.92 22.183-22.15 22.183-12.22 0-22.14-9.929-22.14-22.183z"/>
       </svg>',
        "url" => "https://api.swo.moe/stats/steamfriends/76561198310142748",
        "query" => "data.count"
    ),
);
$subs = array(
    array(
        "id" => "email",
        "name" => "Email 订阅",
        "desc" => "Email 订阅本站",
        "href" => "https://listmonk.idealclover.cn/subscription/form",
        "color" => "#168de2",
        "icon" => '<svg t="1616322364939" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="4702" width="20" height="20"><path d="M854.016 342.016l0-86.016-342.016 214.016-342.016-214.016 0 86.016 342.016 212.010667zM854.016 169.984q34.005333 0 59.008 25.984t25.002667 59.989333l0 512q0 34.005333-25.002667 59.989333t-59.008 25.984l-683.989333 0q-34.005333 0-59.008-25.984t-25.002667-59.989333l0-512q0-34.005333 25.002667-59.989333t59.008-25.984l683.989333 0z" p-id="4703" fill="#168de2"></path></svg>',
        "action" => "订阅"
    ),
    array(
        "id" => "rss",
        "name" => "RSS 订阅",
        "desc" => "RSS: https://idealclover.top/feed",
        "href" => "https://idealclover.top/feed",
        "color" => "#ffa500",
        "icon" => '<svg t="1616322423362" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="5584" width="20" height="20"><path d="M724.4 304.4C566.6 144 374.8 66.3 151.4 66.3c-21.9 0-41.2 7.2-58.2 24.2-14.6 17.1-24.4 34.1-21.9 58.4-2.4 21.9 7.2 43.7 21.9 58.2 17 14.5 36.4 24.2 58.2 24.2 179.7 0 330.3 63.1 456.6 189.4 126.2 124 189.3 274.5 189.3 454.2-2.4 21.9 7.2 41.4 21.9 58.4 17 14.6 36.5 24.2 58.2 24.2 24.2 0 43.7-9.7 58.4-24.2 17-17 24.2-36.4 24.2-58.4 0.1-225.7-77.6-415.1-235.6-570.5z m-573 51c145.7 0 267.2 51 369.1 150.6 99.6 102 150.6 223.4 150.6 369.1 0 21.9-7.2 41.4-21.9 58.4-17 14.6-36.5 24.2-58.2 24.2-24.2 0-43.7-9.7-58.2-24.2-17-17-24.2-36.4-24.2-58.4 0-99.6-36.5-182.1-104.5-252.6-70.5-68-153-104.3-252.6-104.3-21.9 0-41.2-7.2-58.2-21.9-14.6-17-24.2-36.5-21.9-58.4-2.5-24.2 7.2-43.7 21.9-58.4 16.8-16.9 36.2-24.1 58.1-24.1z m58.3 308.4c38.9 0 75.2 14.5 102 41.2 26.7 29.1 43.7 63.1 43.7 104.5 0 38.9-17 75.2-43.7 102-26.7 29.1-63.1 43.7-102 43.7-41.2 0-75.4-14.6-104.5-43.7-26.7-26.8-41.2-63.2-41.2-102 0-41.4 14.5-75.4 41.2-104.5 29.1-26.7 60.7-41.2 99.6-41.2h4.9z" p-id="5585" fill="#ffa500"></path></svg>',
        "url" => "https://api.spencerwoo.com/substats/?source=inoreader%7Cfeedly%7CfeedsPub&queryKey=https://idealclover.top/feed",
        "query" => "data.data.totalSubs"
    ),
    array(
        "id" => "telegram",
        "name" => "Telegram 订阅",
        "desc" => "Telegram: @idealcloverchannel",
        "href" => "https://t.me/idealcloverchannel",
        "color" => "#2ca5e0",
        "icon" => '<svg t="1616322471410" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="6372" width="20" height="20"><path d="M512 16C238 16 16 238 16 512s222 496 496 496 496-222 496-496S786 16 512 16z m243.6 339.8l-81.4 383.6c-6 27.2-22.2 33.8-44.8 21l-124-91.4-59.8 57.6c-6.6 6.6-12.2 12.2-25 12.2l8.8-126.2 229.8-207.6c10-8.8-2.2-13.8-15.4-5l-284 178.8-122.4-38.2c-26.6-8.4-27.2-26.6 5.6-39.4l478.2-184.4c22.2-8 41.6 5.4 34.4 39z" fill="#2ca5e0" p-id="6373"></path></svg>',
        "url" => "https://api.swo.moe/stats/telegram/idealcloverchannel",
        "query" => "data.count"
    ),
);
// Last known public counts for offline rendering or unavailable providers.
$counts = [
    'zhihu' => 2916, 'bilibili' => 1756, 'github' => 902, 'jike' => 594, 'xiaohongshu' => 418,
    'sspai' => 115, 'netease' => 87, 'steam' => 70, 'rss' => 92, 'telegram' => 183,
];
$renderLinks = static function ($links) use ($counts) {
    foreach ($links as $i): ?>
        <a class="shield-item" href="<?php echo htmlspecialchars($i['href']); ?>" rel="noreferrer"
            <?php if ($i['id'] === 'rss'): ?>target="_blank"<?php endif; ?>
            <?php if (isset($i['url'])): ?>data-url="<?php echo htmlspecialchars($i['url']); ?>" data-query="<?php echo $i['query']; ?>"<?php endif; ?>>
            <span class="network-icon" aria-hidden="true"><?php echo $i['icon']; ?></span>
            <span><?php echo $i['name']; ?></span>
            <?php if (isset($i['action'])): ?>
                <span class="network-action"><?php echo $i['action']; ?></span>
            <?php else: ?>
                <span class="shield-number" title="<?php echo isset($counts[$i['id']]) ? '最近记录' : '暂无数据'; ?>"><?php echo $counts[$i['id']] ?? '—'; ?></span>
            <?php endif; ?>
        </a>
    <?php endforeach;
};
?>
<aside id="blog-sidebar" class="col-12 col-lg-4 sidebar" aria-label="博客侧栏">
    <button type="button" class="quick-search search-form-input" aria-haspopup="dialog" hidden>搜博客
        <svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg>
    </button>
    <section class="author-box">
        <a href="https://icl.moe/" class="author-intro" aria-label="翠翠 idealclover 的个人主页">
            <img src="<?php $this->options->themeUrl('assets/imgs/portrait.png'); ?>" width="58" height="58" alt="">
            <span><strong>翠翠 idealclover</strong>严肃活泼，热忱真诚</span>
        </a>
        <details class="network">
            <summary>关注翠翠</summary>
            <?php $renderLinks($info); ?>
        </details>
        <details class="network">
            <summary>打赏支持</summary>
            <a href="https://donate.idealclover.cn/" rel="noreferrer" target="_blank">
                <span class="network-icon"><img src="<?php $this->options->themeUrl('assets/imgs/alipay-wechat.svg'); ?>" alt=""></span>
                支付宝/微信
            </a>
            <a href="https://afdian.com/a/idealclover" rel="noreferrer" target="_blank">
                <span class="network-icon"><img src="<?php $this->options->themeUrl('assets/imgs/afdian.svg'); ?>" alt=""></span>
                爱发电
            </a>
        </details>
    </section>
    <details class="network" open>
        <summary>订阅博客</summary>
        <?php $renderLinks($subs); ?>
        <a class="shield-item" href="<?php $this->options->themeUrl('assets/imgs/wechat-mini.png'); ?>" aria-haspopup="dialog" aria-controls="wechat-mini">
            <span class="network-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="#07b85b"/><path d="M8 12a3 3 0 1 0 4 2.83V9.17a3 3 0 1 1 4 2.83" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
            </span>
            <span>微信小程序</span><span class="network-action">查看</span>
        </a>
    </details>
    <nav id="toc" aria-label="文章目录" hidden></nav>
</aside>
<dialog id="wechat-mini" aria-labelledby="wechat-title">
    <strong id="wechat-title">翠翠的个人空间</strong>
    <button type="button" aria-label="关闭小程序码">
        <svg width="20" height="20" viewBox="0 0 20 20" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4l12 12M4 16L16 4"/></svg>
    </button>
    <img src="<?php $this->options->themeUrl('assets/imgs/wechat-mini.png'); ?>" loading="lazy" width="944" height="944" alt="翠翠的个人空间微信小程序码">
    <p>用微信扫一扫，或长按识别小程序码</p>
</dialog>
