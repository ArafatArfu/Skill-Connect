import { GraduationCap, Users, FileCheck } from 'lucide-react';

const stats = [
  { icon: GraduationCap, value: '18,560+', label: 'Students Trained', color: 'bg-rose-100 text-rose-600' },
  { icon: Users, value: '2,450+', label: 'Active Volunteers', color: 'bg-rose-100 text-rose-600' },
  { icon: FileCheck, value: '12,750+', label: 'Certificates Issued', color: 'bg-rose-100 text-rose-600' },
];

export const Stats = () => {
  return (
    <section className="w-full px-4 py-12 sm:px-6 lg:px-8">
      <div className="mx-auto grid max-w-7xl gap-6 sm:grid-cols-2 lg:grid-cols-3">
        {stats.map((stat) => (
          <div
            key={stat.label}
            className="flex items-center gap-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition hover:shadow-md"
          >
            <div className={`flex h-14 w-14 shrink-0 items-center justify-center rounded-full ${stat.color}`}>
              <stat.icon className="h-7 w-7" />
            </div>
            <div>
              <p className="text-2xl font-bold text-rose-600">{stat.value}</p>
              <p className="text-sm font-medium text-gray-600">{stat.label}</p>
            </div>
          </div>
        ))}
      </div>
    </section>
  );
};
