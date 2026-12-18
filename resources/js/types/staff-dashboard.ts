/** 返却期限を過ぎた本(1冊分) */
export type OverdueLoan = {
    loan_id: number;
    book_title: string;
    days_overdue: number;
};

/** 返却期限を過ぎた本がある利用者。loans は過ぎた日数の多い順 */
export type OverdueUser = {
    user_id: number;
    user_name: string;
    user_card_id: string;
    loans: OverdueLoan[];
};

/** 施設間で運ぶ本(1冊分) */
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
