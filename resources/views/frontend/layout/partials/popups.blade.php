{{-- Popup liên hệ --}}
<div class="popup-common" id="popup-lien-he">
    <div class="title-popup"><span>Liên hệ với chúng tôi</span><i class="close" onclick="closePopup()">x</i></div>
    <div class="content-popup">
        <form>
            <table width="100%" class="tbl-common">
                <tr><td><b>Tên đầy đủ</b></td><td><input type="text" name="contact_name" class="form-control"/></td></tr>
                <tr><td><b>Email</b></td><td><input type="text" name="contact_email" class="form-control"/></td></tr>
                <tr><td><b>Điện thoại</b></td><td><input type="text" name="contact_tel" class="form-control"/></td></tr>
                <tr><td><b>Nội dung</b></td><td><textarea rows="6" name="contact_message" class="form-control"></textarea></td></tr>
                <tr><td></td><td class="pt-2">
                    <input type="button" class="btn btn-secondary" value="Hủy" onclick="closePopup()"/>
                    <input type="button" class="btn btn-primary" value="Gửi liên hệ"/>
                </td></tr>
            </table>
        </form>
    </div>
</div>

{{-- Popup địa chỉ --}}
<div class="popup-common" id="popup-address">
    <div class="title-popup"><span>Địa chỉ liên hệ mua hàng</span><i class="close" onclick="closePopup()">x</i></div>
    <div class="content-popup" style="padding:20px;">
        <p><b>Showroom Laptop World</b><br>
        Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM<br>
        Hotline: <a href="tel:0961560888">0961.560.888</a><br>
        Email: info@laptopworld.vn</p>
    </div>
</div>

{{-- Popup facebook --}}
<div class="popup-common" id="popup-facebook">
    <div class="title-popup"><span>Quan tâm đến chúng tôi</span><i class="close" onclick="closePopup()">x</i></div>
    <div class="content-popup" style="padding:20px; font-size:14px;">
        <p>Hãy <b class="red">Like fanpage</b> để theo dõi ưu đãi mới nhất!</p>
    </div>
</div>
