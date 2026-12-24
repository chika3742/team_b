import type { InertiaLinkProps } from '@inertiajs/react';
import { Link, router, usePage } from '@inertiajs/react';
import { LogOut, Menu } from 'lucide-react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import {
    Sheet,
    SheetContent,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { cn } from '@/lib/utils';
import { logout } from '@/routes';
import { dashboard } from '@/routes/staff';
import { create as createUser, index as userIndex } from '@/routes/staff/users';

type StaffNavItem = {
    title: string;
    /** まだ画面がない項目は null。画面ができたら、その Issue でルートを入れる */
    href: NonNullable<InertiaLinkProps['href']> | null;
};

const navItems: StaffNavItem[] = [
    { title: 'トップ', href: dashboard() },
    { title: '蔵書検索・予約', href: null },
    { title: '利用者一覧', href: userIndex() },
    { title: '利用者新規登録', href: createUser() },
    { title: '蔵書追加', href: null },
    { title: '予約図書一覧', href: null },
    { title: '図書配送', href: null },
];

type Props = {
    children: ReactNode;
};

/**
 * 職員ページの枠。Figma の staff_home に合わせる。
 * 寸法は Figma(幅 1440px)と同じ px。タブレットより狭い幅では、サイドバーを隠して「メニュー」から開く
 */
export default function StaffLayout({ children }: Props) {
    const [isMenuOpen, setIsMenuOpen] = useState(false);

    return (
        <div className="bg-library-page text-library-ink min-h-svh lg:flex">
            <aside className="bg-library-sidebar border-library-line hidden w-69.25 shrink-0 border-r lg:block">
                <StaffSidebarContent />
            </aside>

            <div className="bg-library-sidebar border-library-line flex items-center border-b px-4 py-2 lg:hidden">
                <Sheet open={isMenuOpen} onOpenChange={setIsMenuOpen}>
                    <SheetTrigger
                        className="flex cursor-pointer items-center gap-2 rounded-md p-2 text-base"
                        aria-label="メニューを開く"
                    >
                        <Menu className="size-6" />
                        メニュー
                    </SheetTrigger>
                    <SheetContent
                        side="left"
                        className="bg-library-sidebar text-library-ink w-69.25 overflow-y-auto p-0"
                    >
                        <SheetTitle className="sr-only">
                            職員メニュー
                        </SheetTitle>
                        {/* 枠はページを移動しても作り直されないので、リンクを押したら自分で閉じる */}
                        <StaffSidebarContent
                            onNavigate={() => setIsMenuOpen(false)}
                        />
                    </SheetContent>
                </Sheet>
            </div>

            <main className="min-w-0 flex-1 px-4 py-8 md:px-8 lg:pt-12.5 lg:pr-17.25 lg:pb-5.75 lg:pl-18.75">
                {children}
            </main>
        </div>
    );
}

function StaffSidebarContent({ onNavigate }: { onNavigate?: () => void }) {
    const { auth } = usePage().props;
    const { isCurrentUrl } = useCurrentUrl();
    const facilityName = auth.user.home_facility_name;

    return (
        <div className="flex flex-col items-center px-7.5 pt-10 pb-8">
            <div className="size-25 rounded-full bg-white" aria-hidden="true" />
            <p className="mt-6.5 text-xl">{auth.user.name}</p>
            {facilityName && (
                <p className="border-library-ink mt-4.5 w-36 border py-2 text-center text-sm">
                    所属：{facilityName}
                </p>
            )}

            <nav aria-label="職員メニュー" className="mt-10.75 w-full">
                <ul className="flex flex-col gap-4.75">
                    {navItems.map((item) => (
                        <li key={item.title}>
                            <StaffNavLink
                                item={item}
                                isCurrent={
                                    item.href !== null &&
                                    isCurrentUrl(item.href)
                                }
                                onNavigate={onNavigate}
                            />
                        </li>
                    ))}
                </ul>
            </nav>

            <Link
                href={logout()}
                as="button"
                onClick={() => router.flushAll()}
                className="text-library-ink-muted hover:bg-library-page/60 mt-10 flex w-full cursor-pointer items-center gap-2 rounded-md px-2 py-2 text-lg"
            >
                <LogOut className="size-5" />
                ログアウト
            </Link>
        </div>
    );
}

function StaffNavLink({
    item,
    isCurrent,
    onNavigate,
}: {
    item: StaffNavItem;
    isCurrent: boolean;
    onNavigate?: () => void;
}) {
    const className = cn(
        'block w-full rounded-md px-2 py-1.75 text-lg',
        isCurrent
            ? 'bg-library-orange font-bold text-white'
            : 'text-library-ink-muted',
    );

    if (item.href === null) {
        return (
            <span className={className}>
                {item.title}
                <span className="sr-only">(準備中)</span>
            </span>
        );
    }

    return (
        <Link
            href={item.href}
            prefetch
            onClick={onNavigate}
            aria-current={isCurrent ? 'page' : undefined}
            className={cn(className, !isCurrent && 'hover:bg-library-page/60')}
        >
            {item.title}
        </Link>
    );
}
