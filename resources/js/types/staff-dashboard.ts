/**
 * 返却期限を過ぎた貸し出し(本1冊分)。API 設計書の overdue_loans の1件。
 * 設計書の user_no は、#53 で決まった user_card_id にしている
 */
export type OverdueLoan = {
    loan_id: number;
    book_title: string;
    days_overdue: number;
    user_name: string;
    user_card_id: string;
};

/**
 * 施設間で運ぶ本(1冊分)。
 * 配送予定書籍は API 設計書にない。どう作る予定だったかをチームに確かめるまで、仮のデータで表示している
 */
export type DeliveryItem = {
    reservation_id: number;
    book: {
        title: string;
        author: string;
        image_url: string | null;
    };
    /** 受取では送り元、配送では送り先の館 */
    facility_name: string;
};

export type Deliveries = {
    receive: DeliveryItem[];
    send: DeliveryItem[];
};
