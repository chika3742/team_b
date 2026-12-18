import { ChevronDown, ChevronUp } from 'lucide-react';
import { useState } from 'react';
import { cn } from '@/lib/utils';
import type { OverdueLoan } from '@/types';

type Props = {
    loans: OverdueLoan[];
};

/** 期限を過ぎた本を、利用者1人分にまとめたもの。loans は過ぎた日数の多い順 */
type OverdueUser = {
    user_card_id: string;
    user_name: string;
    loans: OverdueLoan[];
};

/**
 * 本1冊ずつの一覧を、利用者ごとにまとめる。
 * 利用者は、いちばん日数が過ぎた本の多い順に並べる。元の配列は書き換えない
 */
function groupByUser(loans: OverdueLoan[]): OverdueUser[] {
    const users = new Map<string, OverdueUser>();

    for (const loan of loans) {
        const user = users.get(loan.user_card_id);

        if (user) {
            user.loans.push(loan);
        } else {
            users.set(loan.user_card_id, {
                user_card_id: loan.user_card_id,
                user_name: loan.user_name,
                loans: [loan],
            });
        }
    }

    return [...users.values()]
        .map((user) => ({
            ...user,
            loans: user.loans.toSorted(
                (a, b) => b.days_overdue - a.days_overdue,
            ),
        }))
        .toSorted((a, b) => b.loans[0].days_overdue - a.loans[0].days_overdue);
}

/** 職員トップの「返却期限間近」。利用者ごとに、期限を過ぎた本を開いて見られる */
export function OverdueLoanList({ loans }: Props) {
    const users = groupByUser(loans);
    const [openCardId, setOpenCardId] = useState<string | null>(
        users[0]?.user_card_id ?? null,
    );

    return (
        <section aria-labelledby="overdue-heading">
            <h2
                id="overdue-heading"
                className="ml-1.5 text-[28px] leading-[35px] font-bold"
            >
                返却期限間近
            </h2>

            <div className="border-library-overdue-line bg-library-overdue mt-3.5 rounded-lg border px-4 pt-6.5 pb-8.5 md:px-7.5">
                <h3 className="text-library-overdue-ink ml-6.5 text-2xl font-bold">
                    期限過ぎ図書
                </h3>

                {users.length === 0 ? (
                    <p className="mt-6 ml-6.5 text-base">
                        期限を過ぎた本はありません。
                    </p>
                ) : (
                    <ul className="mt-5.75 flex flex-col gap-8.25">
                        {users.map((user) => (
                            <OverdueUserRow
                                key={user.user_card_id}
                                user={user}
                                isOpen={openCardId === user.user_card_id}
                                onToggle={() =>
                                    setOpenCardId(
                                        openCardId === user.user_card_id
                                            ? null
                                            : user.user_card_id,
                                    )
                                }
                            />
                        ))}
                    </ul>
                )}
            </div>
        </section>
    );
}

function OverdueUserRow({
    user,
    isOpen,
    onToggle,
}: {
    user: OverdueUser;
    isOpen: boolean;
    onToggle: () => void;
}) {
    const [firstLoan, ...otherLoans] = user.loans;
    const canOpen = otherLoans.length > 0;
    const panelId = `overdue-user-${user.user_card_id}`;

    const header = (
        <>
            <span
                className={cn(
                    'w-24.5 shrink-0',
                    isOpen ? 'text-xl font-bold' : 'text-base',
                )}
            >
                {user.user_name}
            </span>
            <span className="w-27 shrink-0 text-base text-[#606060]">
                ID:{user.user_card_id}
            </span>
            <span className={isOpen ? 'text-xl font-bold' : 'text-sm'}>
                {firstLoan.book_title}
            </span>
            <span
                className={cn(
                    'ml-8 shrink-0',
                    isOpen
                        ? 'text-library-alert text-[22px] font-bold'
                        : 'text-sm',
                )}
            >
                {firstLoan.days_overdue}日経過
            </span>
            {isOpen && (
                <span className="mr-4.5 ml-auto shrink-0 text-sm text-[#8d8d8d]">
                    他に{otherLoans.length}冊超過しています
                </span>
            )}
            {canOpen && (
                <span className={cn('shrink-0', !isOpen && 'ml-auto')}>
                    {isOpen ? (
                        <ChevronUp className="size-6 stroke-1" />
                    ) : (
                        <ChevronDown className="size-6 stroke-1" />
                    )}
                </span>
            )}
        </>
    );

    const headerClassName =
        'flex min-h-14.75 w-full flex-wrap items-center gap-y-1 py-2 pr-6.75 pl-6.5 text-left';

    return (
        <li
            className={cn(
                'overflow-hidden rounded-sm bg-white shadow-[0_2px_4px_rgba(0,0,0,0.2)]',
                isOpen && 'border-library-alert -ml-1.25 border-l-5',
            )}
        >
            {canOpen ? (
                <button
                    type="button"
                    onClick={onToggle}
                    aria-expanded={isOpen}
                    aria-controls={panelId}
                    className={headerClassName}
                >
                    {header}
                </button>
            ) : (
                <div className={headerClassName}>{header}</div>
            )}

            {canOpen && isOpen && (
                <ul
                    id={panelId}
                    className="bg-library-panel flex flex-col gap-3.5 pt-3.75 pr-4 pb-7.5 pl-4 md:pr-6.25 md:pl-65"
                >
                    {otherLoans.map((loan) => (
                        <li
                            key={loan.loan_id}
                            className="flex min-h-15 items-center justify-between gap-4 bg-white px-4 md:pr-10 md:pl-11.5"
                        >
                            <span className="text-xl font-bold text-black">
                                {loan.book_title}
                            </span>
                            <span className="text-library-alert shrink-0 text-[22px] font-bold">
                                {loan.days_overdue}日経過
                            </span>
                        </li>
                    ))}
                </ul>
            )}
        </li>
    );
}
