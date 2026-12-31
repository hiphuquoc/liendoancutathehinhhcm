 

  <!-- start footer section -->
  <footer>
    <div class="container">
      <!-- registry email -->
      @include('wallpaper.snippets.registryEmail')
      <!-- end card section -->
      <div class="row">
        <div class="col-lg-12 col-sm-12 col-xs-12">
          <div class="footer-logo"> <img src="{{ \App\Helpers\Image::getUrlImageCloud('storage/images/logo-liendoancuta-white-large.webp') }}" alt="logo liên đoàn cử tạ thể hình TPHCM" class="img-fluid">
          </div>
          <div class="footer-nav">
            <ul>
              <li><a href="/">TRANG CHỦ</a></li>
              <li><a href="/gioi-thieu">GIỚI THIỆU</a></li>
              <li><a href="/khoa-hoc">KHÓA HỌC</a></li>
              <li><a href="/lich-hoc">LỊCH HỌC</a></li>
              <li><a href="/huan-luyen-vien">HUẤN LUYỆN VIÊN</a></li>
              <li><a href="/tin-tuc">TIN TỨC</a></li>
              <li><a href="/lien-he">LIÊN HỆ</a></li>
            </ul>
          </div>
          <div class="footer-content">
            <p>Cùng Liên đoàn Cử tạ - Thể hình TP.HCM nâng cao sức khỏe, rèn luyện thể lực bền bỉ, vượt qua giới hạn bản thân và khám phá sức mạnh tiềm ẩn của bạn thân. Để lan tỏa tinh thần sống tích cực, hướng đến một cuộc sống năng động và tràn đầy năng lượng mỗi ngày ngay từ hôm nay nhé!</p>
          </div>
          <div class="footer-social-link">
            <ul>
              <li><span><i class="fa fa-phone" aria-hidden="true"></i></span><a href="tel:0903789820">0917 478 720</a></li>
              <li><span><i class="fa fa-envelope" aria-hidden="true"></i></span><a href="mailto:info@liendoancutathehinhhcm.com.vn">info@liendoancutathehinhhcm.com.vn</a>
              </li>
            </ul>
          </div>
          <div class="bottom-line"></div>
        </div>
        <div class="col-lg-6 col-sm-6 col-xs-12">
          <div class="footer-tag-">
            <p>Bản quyền ® {{ date('Y') }} <a href="{{ url('/') }}" aria-label="{{ config('schema.name') }}">{{ config('schema.name') }}</a>. Thiết kế và phát triển bởi Phạm Văn Phú. Mọi quyền được bảo lưu.</p>
          </div>
        </div>
        <div class="col-lg-6 col-sm-6 col-xs-12">
          <div class="footer-tag-2">
            <ul>
              <li><a href="https://www.facebook.com/liendoancutathehinhtphcm"><i class="fa-brands fa-facebook-f"></i></a></li>
              <li><a href="#!"><i class="fa-brands fa-youtube"></i></a></li>
              <li><a href="#!"><i class="fa-brands fa-instagram"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <!-- start footer section -->