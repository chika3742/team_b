import type { KeyboardEvent } from 'react';
import { useRef, useState } from 'react';
import { cn } from '@/lib/utils';
import type { Deliveries, DeliveryItem } from '@/types';

type Props = {
    deliveries: Deliveries;
};

const tabs = [
    { key: 'receive', label: '受取' },
    { key: 'send', label: '配送' },
] as const;

type TabKey = (typeof tabs)[number]['key'];

/**
 * 職員トップの「配送予定書籍」。受取と配送をタブで切り替える。
 * タブは WAI-ARIA のタブの形にし、左右の矢印キーでも切り替えられるようにする
 */
export function DeliveryList({ deliveries }: Props) {
    const [currentTab, setCurrentTab] = useState<TabKey>('receive');
    const tabRefs = useRef<Record<TabKey, HTMLButtonElement | null>>({
        receive: null,
        send: null,
    });
    const items = deliveries[currentTab];

    const handleTabKeyDown = (event: KeyboardEvent<HTMLButtonElement>) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
            return;
        }

        event.preventDefault();
        const index = tabs.findIndex((tab) => tab.key === currentTab);
        const step = event.key === 'ArrowRight' ? 1 : -1;
        const nextKey = tabs[(index + step + tabs.length) % tabs.length].key;
        setCurrentTab(nextKey);
        tabRefs.current[nextKey]?.focus();
    };

    return (
        <section aria-labelledby="delivery-heading" className="mt-6.5">
            <h2
                id="delivery-heading"
                className="ml-1.5 text-[28px] leading-[35px] font-bold"
            >
                配送予定書籍
            </h2>

            <div
                role="tablist"
                aria-labelledby="delivery-heading"
                className="mt-6 ml-4.5 flex"
            >
                {tabs.map((tab) => {
                    const isCurrent = currentTab === tab.key;

                    return (
                        <button
                            key={tab.key}
                            ref={(element) => {
                                tabRefs.current[tab.key] = element;
                            }}
                            type="button"
                            role="tab"
                            id={`delivery-tab-${tab.key}`}
                            aria-selected={isCurrent}
                            aria-controls="delivery-panel"
                            tabIndex={isCurrent ? 0 : -1}
                            onClick={() => setCurrentTab(tab.key)}
                            onKeyDown={handleTabKeyDown}
                            className={cn(
                                'h-10.75 w-36 cursor-pointer rounded-t-md border border-b-0 text-base',
                                isCurrent
                                    ? 'bg-library-orange border-library-orange text-white'
                                    : 'border-library-orange/70 text-library-tab-off bg-library-page',
                            )}
                        >
                            {tab.label}
                        </button>
                    );
                })}
            </div>

            <div
                role="tabpanel"
                id="delivery-panel"
                aria-labelledby={`delivery-tab-${currentTab}`}
                tabIndex={0}
                className="border-library-subtle mr-2 rounded-2xl border bg-white px-4 pt-6.5 pb-5.5 lg:pr-9.75 lg:pl-9.5"
            >
                {items.length === 0 ? (
                    <p className="py-6 text-center text-base">
                        予定の本はありません。
                    </p>
                ) : (
                    <ul>
                        {items.map((item) => (
                            <DeliveryRow
                                key={item.reservation_id}
                                item={item}
                            />
                        ))}
                    </ul>
                )}

                <div className="mt-6.25 flex justify-end">
                    {/* 配送管理の画面がまだないので押せない。見た目は Figma のまま */}
                    <button
                        type="button"
                        disabled
                        className="bg-library-orange flex h-9.75 w-42 items-center justify-center rounded-sm text-base font-bold text-white"
                    >
                        配送管理ページへ
                        <span className="sr-only">(準備中)</span>
                    </button>
                </div>
            </div>
        </section>
    );
}

/** 本1冊の行。狭い幅では、館の名前を書名の下に回す */
function DeliveryRow({ item }: { item: DeliveryItem }) {
    return (
        <li className="border-library-divider flex min-h-18 flex-wrap items-center gap-x-6.5 gap-y-2 border-b py-2 pr-3.5 pl-4.25">
            <div className="flex min-w-0 flex-1 basis-56 items-center gap-6.5">
                {item.book.image_url ? (
                    <img
                        src={item.book.image_url}
                        alt=""
                        className="h-14.25 w-9.5 shrink-0 object-cover"
                    />
                ) : (
                    <div
                        aria-hidden="true"
                        className="bg-library-panel h-14.25 w-9.5 shrink-0"
                    />
                )}

                <div className="min-w-0">
                    <p className="text-[22px] leading-7 font-bold">
                        {item.book.title}
                    </p>
                    <p className="text-library-subtle mt-1 text-base">
                        {item.book.author}
                    </p>
                </div>
            </div>

            <span className="border-library-ink ml-auto flex h-9.5 w-29 shrink-0 items-center justify-center border text-base">
                {item.facility_name}
            </span>
        </li>
    );
}
