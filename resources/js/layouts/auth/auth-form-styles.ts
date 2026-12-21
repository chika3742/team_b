/**
 * ログインと仮パスワードの変更の画面で共通に使う見た目。
 * 認証の画面は背景を Figma の色で固定しているので、色はテーマではなく library-* を使う
 */
export const authLabelClassName = 'ml-3 text-lg font-normal md:text-xl';

export const authInputClassName =
    'mt-0.75 h-12.5 rounded-lg border-library-subtle bg-white text-lg placeholder:text-library-placeholder md:h-12.75 md:text-xl';

export const authToggleClassName =
    'rounded-r-lg text-library-ink-muted hover:text-library-ink';

export const authErrorClassName =
    'mt-2 text-base text-red-700 dark:text-red-700';

/** 送信ボタン。幅と上の余白は画面ごとに cn() で足す */
export const authSubmitClassName =
    'bg-library-orange hover:bg-library-orange/90 mx-auto mt-12 flex h-9.5 w-46 rounded-sm text-base font-bold text-white shadow-none md:h-17.5 md:text-[28px]';
