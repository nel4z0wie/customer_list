import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { FC } from 'react';
import { Customer } from '@/types/customer';

type Props = {
  customer: Customer;
  className?: string;
};

const CustomerItemCard: FC<Props> = ({ customer, className }) => {
  return (
    <Card className={className}>
      <CardHeader>
        <CardTitle>{ customer.name }</CardTitle>
        <CardDescription>
            ID: { customer.id }
        </CardDescription>
      </CardHeader>
    </Card>
  );
};

export default CustomerItemCard;
