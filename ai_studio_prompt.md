# Prompt tạo Frontend Dashboard "Phố Cà Phê" trên Google AI Studio

Hãy copy toàn bộ phần bên dưới (từ dòng `Bạn là Senior Frontend Engineer...` đến hết) và dán vào **Google AI Studio**:

---

Bạn là Senior Frontend Engineer & Data Visualization Designer. Hãy xây dựng một ứng dụng web Dashboard phân tích dữ liệu bán hàng cho chuỗi **"Phố Cà Phê" (5 chi nhánh tại TP.HCM, dữ liệu từ 01/2026 đến 11/2026, ~30.000 đơn hàng)**.

## Yêu cầu kỹ thuật & Kiến trúc
- **Tech stack:** React + TypeScript + Tailwind CSS + Recharts (hoặc Lucide React cho icon).
- **Phong cách thiết kế:** Hiện đại, sạch sẽ, tông màu ấm áp của cà phê (nâu espresso, kem sữa, xanh lá nhấn) kết hợp với màu cảnh báo (đỏ/cam) cho các chỉ số bất thường (như chi nhánh Q7 giảm giá quá cao).
- **Tách biệt dữ liệu để dễ nối Backend AWS sau này:**
  - Tạo file `src/data/mockData.ts` chứa toàn bộ dữ liệu mẫu (Mock Data) theo đúng cấu trúc JSON bên dưới.
  - Tạo file `src/services/api.ts` có hàm `getDashboardData()` (hiện tại trả về `mockData`, có comment sẵn chỗ để sau này thay bằng `fetch('https://<aws-backend-url>/api/dashboard')`).
  - Tuyệt đối không hardcode số liệu trực tiếp trong các component biểu đồ.

## Cấu trúc giao diện (Mạch câu chuyện 5 Chương + 3 Đề xuất)

### Header & Bộ lọc
- Tiêu đề: **Phố Cà Phê — Báo Cáo Vận Hành & Chiến Lược Quý Tới**
- Bối cảnh ngắn: *"Mục tiêu: Tăng doanh thu quý tới nhưng không lỗ vì khuyến mãi."*
- Bộ lọc nhanh ở góc trên: Chọn chi nhánh (`Tất cả`, `Q1`, `Q3`, `Q7`, `Bình Thạnh`, `Thủ Đức`).

### Chương 1: Sức khỏe tổng thể — Kinh doanh đang thế nào?
- **KPI Cards:** Tổng doanh thu, Tổng lợi nhuận, Biên lợi nhuận trung bình, Tổng số đơn hàng (~30.000).
- **Biểu đồ 1 (Q1):** Biểu đồ cột ghép Doanh thu & Lợi nhuận theo 5 chi nhánh.
- **Biểu đồ 2 (Q9 & Q10):** Biểu đồ đường thể hiện Tăng trưởng doanh thu theo tháng (01/2026 – 11/2026) và Xu hướng trung bình trượt 7 ngày (7-day moving average).
- **Box Kết luận:** Chỉ ra chi nhánh dẫn đầu và tháng tăng/giảm nổi bật.

### Chương 2: Vì sao doanh thu cao mà lợi nhuận không cao? (Trọng tâm)
- **Biểu đồ 3 (Q7):** Biểu đồ cột so sánh **Tỷ lệ giảm giá (%)** và **Biên lợi nhuận (%)** giữa 5 chi nhánh. Làm nổi bật **Q7** (màu đỏ cảnh báo) vì giảm giá gấp 3–4 lần các chi nhánh khác khiến biên lợi nhuận thấp nhất.
- **Biểu đồ 4 (Q2):** Biểu đồ cột ngang Top sản phẩm theo Biên lợi nhuận.
- **Box Kết luận (Highlight):** *"Phát hiện chính: Chi nhánh Q7 đang lạm dụng giảm giá (gấp 3–4 lần chi nhánh khác), kéo biên lợi nhuận xuống mức thấp nhất hệ thống."*

### Chương 3: Vận hành — Bán lúc nào, ai bán tốt?
- **Biểu đồ 5 (Q6):** Biểu đồ nhiệt (Heatmap) hoặc biểu đồ cột theo khung giờ trong ngày (07h–22h) để thấy rõ giờ cao điểm **17h–19h**.
- **Bảng xếp hạng (Q8):** Top nhân viên xuất sắc nhất theo từng chi nhánh (hiển thị tên, chi nhánh, doanh thu, hạng).
- **Biểu đồ 6 (Q3):** Biểu đồ tròn (Donut chart) cơ cấu Phương thức thanh toán (Tiền mặt, Chuyển khoản/QR, Ví điện tử, Thẻ).

### Chương 4: Khách hàng — Ai đáng giữ?
- **Biểu đồ 7 (Q5 & Q4):** Phân nhóm khách hàng (`VIP`, `Thường`, `Mới`) kèm tỷ trọng đóng góp doanh thu (nhấn mạnh nhóm VIP ít người nhưng đóng góp phần lớn doanh thu) và số lượng khách chi tiêu trên trung bình.
- **Biểu đồ 8 (Q11):** Bảng/Biểu đồ **Cohort Retention** theo tháng (cho thấy tỷ lệ khách quay lại rớt mạnh nhất sau tháng đầu tiên).
- **Bảng tóm tắt (Q12):** Phân khúc **RFM** (Champions, Loyal, At Risk, Lost).

### Chương 5: Tăng doanh thu — Bán thêm gì?
- **Danh sách/Biểu đồ (Q13):** Top 5 cặp món hay được mua cùng nhau nhất (Market Basket) kèm tỷ lệ xuất hiện chung để gợi ý bán Combo.

### Phần "So What?" — 3 Đề xuất hành động cho Giám đốc
Hiển thị 3 thẻ (Action Cards) nổi bật ở cuối trang:
1. **Siết khuyến mãi tại Q7:** Đặt trần giảm giá theo từng nhóm sản phẩm, cắt các mã giảm giá sâu không hiệu quả.
2. **Tối ưu nhân sự & Thưởng:** Tăng ca khung giờ **17h–19h** và áp dụng thưởng **1% doanh thu** cho nhân viên top đầu mỗi chi nhánh.
3. **Giữ chân & Bán chéo:** Tung **voucher quay lại trong 30 ngày** cho khách mới và tạo **Combo** từ các cặp món hay mua cùng nhau.

---

## Cấu trúc Mock Data mẫu (`src/data/mockData.ts`)
Hãy tạo dữ liệu giả lập hợp lý, sát với kịch bản trên theo cấu trúc sau:
```typescript
export interface DashboardData {
  summary: {
    totalRevenue: number;
    totalProfit: number;
    profitMargin: number;
    totalOrders: number;
  };
  storePerformance: Array<{
    storeId: string;
    storeName: string;
    revenue: number;
    profit: number;
    discountRate: number; // % giảm giá (Q7 cao gấp 3-4 lần)
    profitMargin: number; // % biên lợi nhuận (Q7 thấp nhất)
  }>;
  monthlyGrowth: Array<{
    month: string; // '2026-01' -> '2026-11'
    revenue: number;
    growthRate: number; // % so với tháng trước
    movingAvg7d: number;
  }>;
  productMargins: Array<{
    productName: string;
    category: string;
    revenue: number;
    profitMargin: number;
  }>;
  hourlyTraffic: Array<{
    hour: string; // '07:00' -> '22:00'
    orders: number;
    isPeak: boolean; // true cho 17h-19h
  }>;
  topEmployees: Array<{
    rank: number;
    name: string;
    storeName: string;
    revenue: number;
  }>;
  paymentMethods: Array<{
    method: string;
    percentage: number;
    orders: number;
  }>;
  customerSegments: Array<{
    segment: 'VIP' | 'Thường' | 'Mới';
    customerCount: number;
    revenueContribution: number; // %
  }>;
  cohortRetention: Array<{
    cohortMonth: string;
    month0: number; // 100%
    month1: number; // rớt mạnh
    month2: number;
    month3: number;
  }>;
  rfmSegments: Array<{
    segment: string;
    count: number;
    avgSpend: number;
  }>;
  topCombos: Array<{
    itemA: string;
    itemB: string;
    coOccurrenceCount: number;
    suggestedComboPrice: number;
  }>;
}
```
