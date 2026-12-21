/** よく使う館の選択肢 */
export type FacilityOption = {
    id: number;
    name: string;
};

/** 登録したばかりの利用者。仮パスワードの平文が届くのは、登録の直後の1回だけ */
export type RegisteredUser = {
    user_card_id: string;
    name: string;
    phone: string;
    email: string | null;
    home_facility_name: string | null;
    temporary_password: string;
};
