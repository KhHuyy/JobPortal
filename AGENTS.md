# AGENTS.md — Quy Chuẩn & Hướng Dẫn Phối Hợp UI/UX trong Dự Án JobConnect

Tài liệu này hướng dẫn các AI Agent (Antigravity, Claude, v.v.) và Developer cách phối hợp tối ưu 2 skill thiết kế giao diện chủ lực trong dự án: **UI/UX Pro Max** và **Impeccable**.

---

## 1. Phân Định Vai Trò: "Bộ Não Chiến Lược" & "Đạo Diễn Thực Thi"

| Đặc tính | **UI/UX Pro Max** (Bộ Não Tri Thức) | **Impeccable** (Đạo Diễn Thực Thi) |
|---|---|---|
| **Bản chất** | Searchable Design Intelligence Engine | High-Craft Execution & Polish Director |
| **Thế mạnh** | Cung cấp tri thức chuẩn ngành (Recruitment/Job Board), 194 bảng màu, 80 UI styles, 74 font pairings, best practices theo stack (Vue 3, Laravel). | Định hình Mode giao diện (*Persuade* vs *Operate*), quy chuẩn Craft Floor, audit chi tiết (a11y, responsive, edge cases), kỹ thuật polish UI. |
| **Khi nào dùng?** | Đầu giai đoạn: Tìm kiếm phong cách, bảng màu, anti-pattern ngành, tra cứu kiến trúc component cho Vue/Bootstrap. | Xuyên suốt & cuối giai đoạn: Tạo component, tinh chỉnh nhịp điệu (spacing, hierarchy), xử lý empty/loading/error states, audit và polish. |

---

## 2. Quy Trình Phối Hợp 5 Bước (End-to-End Workflow)

Mỗi khi phát triển mới hoặc nâng cấp giao diện của JobConnect, Agent cần tuân thủ quy trình sau:

```
[BƯỚC 1: Tri thức ngành]
UI/UX Pro Max Search (Product, Color, Style, Anti-patterns)
          │
          ▼
[BƯỚC 2: Định hình Mode & Cấu trúc]
Impeccable Surface Framing (Persuade vs. Operate)
          │
          ▼
[BƯỚC 3: Triển khai Code theo Stack]
Vue 3 Composition API + Scoped CSS + Bootstrap 5 + UI/UX Pro Max Stack Guidance
          │
          ▼
[BƯỚC 4: Gia cố & Bền vững (Harden & Edge Cases)]
Impeccable Audit & Harden (Loading, Empty states, Truncation, Responsive)
          │
          ▼
[BƯỚC 5: Kiểm duyệt & Đánh bóng (Craft Floor)]
Impeccable Polish (Contrast, Micro-interactions, Focus states)
```

---

### Bước 1: Khai thác Tri Thức Ngành với `UI/UX Pro Max`

Sử dụng script tìm kiếm của UI/UX Pro Max bằng Python:
```bash
# 1. Tìm thông số chuẩn cho sản phẩm Job Board / Tuyển dụng
python .agent/skills/ui-ux-pro-max/scripts/search.py "recruitment" --domain product

# 2. Tra cứu anti-pattern & quy chuẩn UX cần tránh
python .agent/skills/ui-ux-pro-max/scripts/search.py "job board" --domain ux

# 3. Tra cứu best practice cho Vue 3
python .agent/skills/ui-ux-pro-max/scripts/search.py "forms and filters" --stack vue
```

**Bộ quy tắc đã kiểm chứng cho JobConnect:**
- **Product Type:** Job Board / Recruitment & ATS.
- **Phong cách chủ đạo:** Modern Editorial + Clean Tech (Slate `#f1f5f9` canvas, Indigo/Violet accent `#4f46e5`, border tinh tế `#e2e8f0`).
- **Typography:** Inter / System Sans-serif, độ tương phản cao, phân cấp rõ ràng (H1 bold, lead text 18px muted, body 14-16px).
- **Anti-patterns cần tránh tuyệt đối:**
  - Không dùng gradient tím/hồng chói lọi kiểu AI demo.
  - Không dùng emoji làm icon — bắt buộc dùng **Bootstrap Icons** (`bi-*`) hoặc SVG chuẩn.
  - Không để các badge/tag kỹ năng bị vỡ dòng hoặc tràn màn hình ở mobile.

---

### Bước 2: Phân Định Mode Giao Diện với `Impeccable`

Tùy vào trang đang thao tác, Agent phải xác định đúng **Mode** của Impeccable:

1. **Mode `Persuade` (Gây ấn tượng & thúc đẩy hành động):**
   - **Áp dụng cho:** `HomeView.vue`, `JobDetailView.vue`, `CompanyListView.vue`, `CompanyDetailView.vue`.
   - **Mục tiêu:** Tạo cảm xúc tin cậy, thu hút ứng viên & nhà tuyển dụng.
   - **Đặc trưng:** Hero banner thoáng đãng, stat cards nổi bật, thẻ việc làm có dải màu accent bên trái, CTA rõ ràng.

2. **Mode `Operate` (Hiệu suất thao tác & rõ ràng):**
   - **Áp dụng cho:** `RecruiterDashboardView.vue`, `JobApplicantsView.vue` (ATS Pipeline), `MyApplicationsView.vue`, `CandidateProfileView.vue`, `AdminDashboardView.vue`.
   - **Mục tiêu:** Tập trung vào tác vụ, quét thông tin nhanh (scannability), mật độ thông tin hợp lý, không phân tâm.
   - **Đặc trưng:** Bảng dữ liệu sạch, badge trạng thái 5 bước (Pending, Reviewed, Interview, Offered, Rejected) phân biệt màu sắc rõ ràng, form input có focus ring rõ nét.

---

### Bước 3: Triển Khai Code Chuẩn Mực

- **Framework:** Vue 3 (Composition API với `<script setup>`), Pinia Store, Vue Router.
- **Styling:** CSS Scoped trong từng component kết hợp grid của Bootstrap 5.
- **Khả năng chịu lỗi (Resilience):**
  - Mọi view public (`HomeView`, `JobListView`, `JobDetailView`, `CompanyListView`) đều phải có **Fallback Data** cục bộ để giao diện vẫn hiển thị đẹp mắt và đầy đủ tính năng ngay cả khi Backend API offline hoặc đang khởi động.
  - Mã hóa UTF-8 sạch: Không chèn ký tự Unicode thô dễ bị mojibake (`â€"`, `â†—`). Dùng HTML entities (`&mdash;`, `&rarr;`) hoặc Bootstrap Icons.

---

### Bước 4: Gia Cố Giao Diện (`Impeccable Harden`)

Trước khi kết thúc bất kỳ chỉnh sửa UI nào, Agent phải kiểm tra các trường hợp biên:
- [ ] **Empty States:** Khi không có việc làm, không có ứng viên, danh sách đã lưu trống -> Luôn có icon minh họa, tiêu đề nhẹ nhàng và nút CTA điều hướng.
- [ ] **Loading States:** Sử dụng skeleton loaders hoặc spinner có kích thước vừa phải, không làm giật khung layout (CLS = 0).
- [ ] **Responsive Breakpoints:** Kiểm tra tối thiểu trên 4 kích thước:
  - Mobile nhỏ: `375px` - `390px`
  - Tablet: `768px`
  - Laptop: `1024px`
  - Desktop: `1440px`
- [ ] **Text Wrapping:** Tiêu đề công ty hoặc vị trí tuyển dụng quá dài phải tự dàn dòng hoặc elide hợp lý, không được tràn ra ngoài thẻ card.

---

### Bước 5: Tiêu Chuẩn Hoàn Thiện (`Impeccable Craft Floor`)

Áp dụng tiêu chuẩn Craft Floor của Impeccable:
1. **Độ tương phản (Contrast Ratio):** Văn bản trên nền sáng phải đạt tối thiểu `4.5:1` (chuẩn WCAG AA).
2. **Khả năng tương tác (Affordance):** Mọi thành phần click được phải có `cursor: pointer`, hiệu ứng `:hover`, `:active` mượt mà (transition 150ms - 200ms).
3. **Bàn phím & Accessibility:** Trạng thái `:focus-visible` phải có outline rõ ràng (tránh tắt `outline: none` mà không có fallback).
4. **Motion & Animation:** Tôn trọng `prefers-reduced-motion`. Chỉ chuyển động nhẹ nhàng, có mục đích (subtle elevation, fade-in), không dùng animation quá đà.

---

## 3. Bảng Tra Cứu Lệnh Nhanh

| Mục đích | Lệnh thực thi |
|---|---|
| **Tra cứu bảng màu ngành** | `python .agent/skills/ui-ux-pro-max/scripts/search.py "recruitment" -d color` |
| **Tra cứu cặp font chữ** | `python .agent/skills/ui-ux-pro-max/scripts/search.py "editorial" -d typography` |
| **Tra cứu mẹo tối ưu Vue** | `python .agent/skills/ui-ux-pro-max/scripts/search.py "performance" -s vue` |
| **Tra cứu icon chuẩn** | `python .agent/skills/ui-ux-pro-max/scripts/search.py "briefcase" -d icons` |
| **Tạo Design System đầy đủ** | `python .agent/skills/ui-ux-pro-max/scripts/search.py "job recruitment portal" -ds` |

---

## 4. Ghi Chú Dành Riêng Cho AI Agents

- **Không tự ý thay đổi bảng màu cốt lõi** của JobConnect (Indigo `#4f46e5` - Slate `#f1f5f9` - Clean Border `#e2e8f0`) trừ khi có yêu cầu cụ thể từ User.
- Khi nhận yêu cầu nâng cấp giao diện, hãy bắt đầu bằng việc **nhắc lại Mode của trang** và **tiêu chuẩn áp dụng** trước khi bắt tay viết code.
- Luôn chạy kiểm tra build (`npm run build` trong thư mục `frontend`) sau các sửa đổi lớn để đảm bảo không phát sinh lỗi cú pháp hay vỡ template.
