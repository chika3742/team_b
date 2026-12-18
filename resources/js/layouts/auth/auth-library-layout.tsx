import { cn } from '@/lib/utils';
import type { AuthLayoutProps } from '@/types';

/**
 * ログインと仮パスワードの変更の画面の枠。Figma の customer_login と customer_change_password に合わせる。
 * 説明があるとき(変更の画面)は、見出しを上に寄せて、入力欄の位置をログインの画面とそろえる
 */
export default function AuthLibraryLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="bg-library-page text-library-ink min-h-svh">
            <header className="bg-library-orange flex h-12.25 items-center justify-center text-xl text-white md:h-19.75">
                ○○図書館
            </header>

            <main
                className={cn(
                    'mx-auto w-full max-w-157 px-4 pb-12 md:px-0',
                    description ? 'pt-12 md:pt-11' : 'pt-16.5 md:pt-20',
                )}
            >
                <h1 className="text-center text-[22px] leading-7 font-bold md:text-[28px] md:leading-[35px]">
                    {title}
                </h1>

                {description && (
                    <p className="mt-5 text-center text-base md:mt-6.75 md:text-xl">
                        {description}
                    </p>
                )}

                <div
                    className={cn(
                        description ? 'mt-8 md:mt-10.25' : 'mt-9.25 md:mt-15',
                    )}
                >
                    {children}
                </div>
            </main>
        </div>
    );
}
