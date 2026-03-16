<!-- config.html -->
<div id="row-4" class="col-lg-10">
    <p id="text-2"><a style="color: black;" href="index.html"><i class="fa-solid fa-house"></i></a> / Cấu hình</p>
    <h2>Cấu hình hệ thống</h2>

    <!-- Tab Cấu hình -->
    <div class="row">
        <div class="col-lg-12">
            <ul class="nav nav-pills" id="configTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="general-settings-tab" data-bs-toggle="pill" href="#general-settings" role="tab" aria-controls="general-settings" aria-selected="true">Cài đặt chung</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="website-info-tab" data-bs-toggle="pill" href="#website-info" role="tab" aria-controls="website-info" aria-selected="false">Thông tin website</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="security-settings-tab" data-bs-toggle="pill" href="#security-settings" role="tab" aria-controls="security-settings" aria-selected="false">Cài đặt bảo mật</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="email-settings-tab" data-bs-toggle="pill" href="#email-settings" role="tab" aria-controls="email-settings" aria-selected="false">Cài đặt email</a>
                </li>
            </ul>

            <div class="tab-content mt-3" id="configTabsContent">

                <!-- Cài đặt chung -->
                <div class="tab-pane fade show active" id="general-settings" role="tabpanel" aria-labelledby="general-settings-tab">
                    <h3>Cài đặt chung</h3>
                    <form>
                        <div class="mb-3">
                            <label for="site-name" class="form-label">Tên website</label>
                            <input type="text" class="form-control" id="site-name" placeholder="Nhập tên website">
                        </div>
                        <div class="mb-3">
                            <label for="site-description" class="form-label">Mô tả website</label>
                            <textarea class="form-control" id="site-description" rows="3" placeholder="Mô tả ngắn về website"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="site-logo" class="form-label">Logo website</label>
                            <input type="file" class="form-control" id="site-logo">
                        </div>
                        <div class="mb-3">
                            <label for="site-status" class="form-label">Trạng thái website</label>
                            <select class="form-select" id="site-status">
                                <option selected>Chọn trạng thái</option>
                                <option value="active">Kích hoạt</option>
                                <option value="inactive">Tạm dừng</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Lưu cài đặt</button>
                    </form>
                </div>

                <!-- Thông tin website -->
                <div class="tab-pane fade" id="website-info" role="tabpanel" aria-labelledby="website-info-tab">
                    <h3>Thông tin website</h3>
                    <form>
                        <div class="mb-3">
                            <label for="site-address" class="form-label">Địa chỉ website</label>
                            <input type="text" class="form-control" id="site-address" placeholder="Nhập địa chỉ website">
                        </div>
                        <div class="mb-3">
                            <label for="site-phone" class="form-label">Số điện thoại liên hệ</label>
                            <input type="text" class="form-control" id="site-phone" placeholder="Nhập số điện thoại">
                        </div>
                        <div class="mb-3">
                            <label for="site-email" class="form-label">Email liên hệ</label>
                            <input type="email" class="form-control" id="site-email" placeholder="Nhập email">
                        </div>
                        <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
                    </form>
                </div>

                <!-- Cài đặt bảo mật -->
                <div class="tab-pane fade" id="security-settings" role="tabpanel" aria-labelledby="security-settings-tab">
                    <h3>Cài đặt bảo mật</h3>
                    <form>
                        <div class="mb-3">
                            <label for="enable-2fa" class="form-label">Kích hoạt xác thực hai yếu tố</label>
                            <select class="form-select" id="enable-2fa">
                                <option selected>Chọn trạng thái</option>
                                <option value="enabled">Kích hoạt</option>
                                <option value="disabled">Vô hiệu hóa</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="security-questions" class="form-label">Câu hỏi bảo mật</label>
                            <input type="text" class="form-control" id="security-questions" placeholder="Nhập câu hỏi bảo mật">
                        </div>
                        <button type="submit" class="btn btn-primary">Lưu cài đặt bảo mật</button>
                    </form>
                </div>

                <!-- Cài đặt email -->
                <div class="tab-pane fade" id="email-settings" role="tabpanel" aria-labelledby="email-settings-tab">
                    <h3>Cài đặt email</h3>
                    <form>
                        <div class="mb-3">
                            <label for="smtp-server" class="form-label">Máy chủ SMTP</label>
                            <input type="text" class="form-control" id="smtp-server" placeholder="Nhập địa chỉ máy chủ SMTP">
                        </div>
                        <div class="mb-3">
                            <label for="smtp-port" class="form-label">Cổng SMTP</label>
                            <input type="number" class="form-control" id="smtp-port" placeholder="Nhập cổng SMTP">
                        </div>
                        <div class="mb-3">
                            <label for="smtp-username" class="form-label">Tên người dùng SMTP</label>
                            <input type="text" class="form-control" id="smtp-username" placeholder="Nhập tên người dùng SMTP">
                        </div>
                        <div class="mb-3">
                            <label for="smtp-password" class="form-label">Mật khẩu SMTP</label>
                            <input type="password" class="form-control" id="smtp-password" placeholder="Nhập mật khẩu SMTP">
                        </div>
                        <button type="submit" class="btn btn-primary">Lưu cài đặt email</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
